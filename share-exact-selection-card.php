<?php
/**
 * Plugin Name: 1-Click Share My Exact Selection Card
 * Plugin URI:  https://smartchoicelinks.com/
 * Description: Lets readers highlight text and copy a quote with attribution link, share to X, or generate a quote card image.
 * Version:     1.0.1
 * Author:      WP Craft & Tools
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: 1-click-share-my-exact-selection-card
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Share_Exact_Selection_Card {

	public function __construct() {
		add_action( 'wp_footer', array( $this, 'render_ui' ), 99 );
	}

	public function render_ui() {
		$post_title = wp_strip_all_tags( get_the_title() );
		$post_url   = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ) );
		$site_name  = wp_strip_all_tags( get_bloginfo( 'name' ) );
		?>
		<style>
			#sesc-popover {
				position: absolute;
				display: none;
				background: #0f172a;
				color: #ffffff;
				padding: 7px 10px;
				border-radius: 10px;
				box-shadow: 0 12px 28px rgba(15, 23, 42, 0.35);
				z-index: 999999;
				gap: 6px;
				align-items: center;
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
			}
			#sesc-popover button {
				background: rgba(255, 255, 255, 0.16);
				color: #ffffff;
				border: none;
				padding: 6px 10px;
				border-radius: 7px;
				font-size: 13px;
				font-weight: 600;
				cursor: pointer;
				line-height: 1.2;
			}
			#sesc-popover button:hover {
				background: #4f46e5;
			}
			#sesc-modal-backdrop {
				display: none;
				position: fixed;
				inset: 0;
				background: rgba(15, 23, 42, 0.72);
				z-index: 1000000;
				justify-content: center;
				align-items: center;
				padding: 20px;
			}
			#sesc-modal-box {
				background: #ffffff;
				border-radius: 16px;
				max-width: 500px;
				width: 100%;
				padding: 24px;
				text-align: center;
				box-shadow: 0 25px 50px rgba(0,0,0,0.35);
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
			}
			#sesc-canvas-preview {
				width: 100%;
				border-radius: 12px;
				margin: 14px 0;
				box-shadow: 0 8px 20px rgba(0,0,0,0.15);
			}
			.sesc-modal-actions {
				display: flex;
				gap: 10px;
				justify-content: center;
				flex-wrap: wrap;
			}
			.sesc-btn-primary {
				background: #4f46e5;
				color: #fff;
				border: none;
				padding: 10px 18px;
				border-radius: 8px;
				font-weight: 600;
				cursor: pointer;
			}
			.sesc-btn-secondary {
				background: #e2e8f0;
				color: #0f172a;
				border: none;
				padding: 10px 18px;
				border-radius: 8px;
				font-weight: 600;
				cursor: pointer;
			}
		</style>

		<div id="sesc-popover" role="toolbar" aria-label="<?php echo esc_attr__( 'Share selected text', '1-click-share-my-exact-selection-card' ); ?>">
			<button type="button" id="sesc-copy-quote"><?php echo esc_html__( '📋 Copy Quote', '1-click-share-my-exact-selection-card' ); ?></button>
			<button type="button" id="sesc-share-x"><?php echo esc_html__( '𝕏 Post', '1-click-share-my-exact-selection-card' ); ?></button>
			<button type="button" id="sesc-make-card"><?php echo esc_html__( '🖼️ Quote Card', '1-click-share-my-exact-selection-card' ); ?></button>
		</div>

		<div id="sesc-modal-backdrop">
			<div id="sesc-modal-box">
				<h3 style="margin:0 0 6px;color:#0f172a;font-size:18px;"><?php echo esc_html__( 'Your Shareable Quote Card', '1-click-share-my-exact-selection-card' ); ?></h3>
				<p style="margin:0;color:#475569;font-size:14px;"><?php echo esc_html__( 'Download this image to share on LinkedIn, X, or Stories.', '1-click-share-my-exact-selection-card' ); ?></p>
				<canvas id="sesc-canvas" width="1080" height="620" style="display:none;"></canvas>
				<img id="sesc-canvas-preview" alt="<?php echo esc_attr__( 'Generated Quote Card', '1-click-share-my-exact-selection-card' ); ?>" />
				<div class="sesc-modal-actions">
					<button type="button" class="sesc-btn-primary" id="sesc-download-png"><?php echo esc_html__( '⬇️ Download PNG', '1-click-share-my-exact-selection-card' ); ?></button>
					<button type="button" class="sesc-btn-secondary" id="sesc-close-modal"><?php echo esc_html__( 'Close', '1-click-share-my-exact-selection-card' ); ?></button>
				</div>
			</div>
		</div>

		<script>
		(function() {
			const popover = document.getElementById('sesc-popover');
			if (!popover) return;

			const postTitle = <?php echo wp_json_encode( esc_html( $post_title ) ); ?>;
			const postUrl   = <?php echo wp_json_encode( esc_url_raw( $post_url ) ); ?>;
			const siteName  = <?php echo wp_json_encode( esc_html( $site_name ) ); ?>;
			let selectedText = '';

			function hidePopover() {
				popover.style.display = 'none';
			}

			function handleSelection(e) {
				if (popover.contains(e.target)) return;
				setTimeout(function() {
					const sel = window.getSelection();
					const text = sel ? sel.toString().trim() : '';
					if (text.length >= 8 && text.length <= 420 && sel.rangeCount > 0) {
						selectedText = text;
						const rect = sel.getRangeAt(0).getBoundingClientRect();
						popover.style.display = 'flex';

						let top = window.scrollY + rect.top - popover.offsetHeight - 10;
						if (top < window.scrollY + 36) {
							top = window.scrollY + rect.bottom + 10;
						}

						const left = Math.max(
							12,
							Math.min(
								window.innerWidth - popover.offsetWidth - 12,
								window.scrollX + rect.left + (rect.width / 2) - (popover.offsetWidth / 2)
							)
						);

						popover.style.top = top + 'px';
						popover.style.left = left + 'px';
					} else {
						hidePopover();
					}
				}, 15);
			}

			document.addEventListener('mouseup', handleSelection);
			document.addEventListener('touchend', handleSelection);

			document.getElementById('sesc-copy-quote').addEventListener('click', function() {
				const formatted = '"' + selectedText + '"\n— ' + postTitle + ' (' + postUrl + ')';
				navigator.clipboard.writeText(formatted).then(() => {
					this.textContent = '✅ Copied!';
					setTimeout(() => { this.textContent = '📋 Copy Quote'; hidePopover(); }, 1200);
				});
			});

			document.getElementById('sesc-share-x').addEventListener('click', function() {
				const tweet = encodeURIComponent('"' + selectedText + '" — ' + postTitle);
				const url = encodeURIComponent(postUrl);
				window.open('https://twitter.com/intent/tweet?text=' + tweet + '&url=' + url, '_blank', 'noopener');
				hidePopover();
			});

			document.getElementById('sesc-make-card').addEventListener('click', function() {
				const canvas = document.getElementById('sesc-canvas');
				const ctx = canvas.getContext('2d');

				const grad = ctx.createLinearGradient(0, 0, 1080, 620);
				grad.addColorStop(0, '#1e1b4b');
				grad.addColorStop(0.55, '#312e81');
				grad.addColorStop(1, '#0284c7');
				ctx.fillStyle = grad;
				ctx.fillRect(0, 0, 1080, 620);

				ctx.fillStyle = 'rgba(255,255,255,0.14)';
				ctx.font = 'bold 140px Georgia, serif';
				ctx.fillText('“', 65, 155);

				ctx.fillStyle = '#ffffff';
				ctx.font = '500 36px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
				const words = selectedText.split(/\s+/);
				let line = '';
				let y = 185;
				const maxWidth = 920;
				for (let n = 0; n < words.length; n++) {
					const testLine = line + words[n] + ' ';
					if (ctx.measureText(testLine).width > maxWidth && n > 0) {
						ctx.fillText(line, 80, y);
						line = words[n] + ' ';
						y += 52;
					} else {
						line = testLine;
					}
				}
				ctx.fillText(line, 80, y);

				ctx.strokeStyle = 'rgba(255,255,255,0.25)';
				ctx.beginPath();
				ctx.moveTo(80, 515);
				ctx.lineTo(1000, 515);
				ctx.stroke();

				ctx.fillStyle = '#bae6fd';
				ctx.font = 'bold 24px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
				ctx.fillText(siteName.toUpperCase(), 80, 565);

				ctx.fillStyle = '#e0e7ff';
				ctx.font = '400 22px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
				const shortTitle = postTitle.length > 48 ? postTitle.substring(0, 45) + '...' : postTitle;
				ctx.fillText(shortTitle, 420, 565);

				document.getElementById('sesc-canvas-preview').src = canvas.toDataURL('image/png');
				document.getElementById('sesc-modal-backdrop').style.display = 'flex';
				hidePopover();
			});

			document.getElementById('sesc-download-png').addEventListener('click', function() {
				const link = document.createElement('a');
				link.download = 'quote-card.png';
				link.href = document.getElementById('sesc-canvas').toDataURL('image/png');
				link.click();
			});

			document.getElementById('sesc-close-modal').addEventListener('click', function() {
				document.getElementById('sesc-modal-backdrop').style.display = 'none';
			});
		})();
		</script>
		<?php
	}
}

new Share_Exact_Selection_Card();