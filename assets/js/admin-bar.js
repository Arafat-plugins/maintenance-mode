/**
 * Admin Bar Heartbeat Indicator JavaScript
 * 
 * Handles dynamic status updates and AJAX toggling
 * 
 * @package Heartbeat_Maintenance_Mode
 */

(function($) {
	'use strict';

	/**
	 * Heartbeat Maintenance Mode Admin Bar Handler
	 */
	const HMMAdminBar = {
		
		/**
		 * Initialize
		 */
		init: function() {
			this.bindEvents();
			this.updateStatusDisplay();
		},

		/**
		 * Bind event handlers
		 */
		bindEvents: function() {
			// Click handler for heartbeat indicator
			$(document).on('click', '#wp-admin-bar-hmm-heartbeat-indicator', this.handleToggle.bind(this));
			
			// Listen for status changes from settings page
			this.pollStatus();
		},

		/**
		 * Handle toggle click
		 */
		handleToggle: function(e) {
			e.preventDefault();
			e.stopPropagation();

			const $container = $('.hmm-heartbeat-container');
			const currentStatus = $container.data('maintenance-status');

			// Show loading state
			$container.css('opacity', '0.5');

			// AJAX request
			$.ajax({
				url: hmmData.ajaxUrl,
				type: 'POST',
				data: {
					action: 'hmm_toggle_maintenance',
					nonce: hmmData.nonce
				},
				success: function(response) {
					if (response.success) {
						HMMAdminBar.updateIndicator(response.data.status === 'active');
						
						// Show success notice
						if (typeof wp !== 'undefined' && wp.data && wp.data.dispatch) {
							wp.data.dispatch('core/notices').createNotice(
								'success',
								response.data.message,
								{ isDismissible: true, type: 'snackbar' }
							);
						}
					}
				},
				error: function() {
					$container.css('opacity', '1');
					alert('Error toggling maintenance mode. Please try again.');
				},
				complete: function() {
					$container.css('opacity', '1');
				}
			});
		},

		/**
		 * Update indicator based on status
		 */
		updateIndicator: function(isActive) {
			const $wrapper = $('.hmm-indicator-wrapper');
			const $container = $('.hmm-heartbeat-container');
			const $line = $container.find('.hmm-ecg-line');
			const $svg = $container.find('svg');
			
			// Remove existing classes
			$container.removeClass('hmm-status-active hmm-status-inactive');
			
			// Add appropriate class
			$container.addClass(isActive ? 'hmm-status-active' : 'hmm-status-inactive');
			$container.data('maintenance-status', isActive ? '1' : '0');

			// Update gradient based on status
			if (isActive) {
				$line.attr('stroke', 'url(#hmmGradientActive)');
			} else {
				$line.attr('stroke', 'url(#hmmGradientInactive)');
			}

			// Update text indicator
			let $statusLabel = $wrapper.find('.hmm-status-label');
			if (isActive) {
				if ($statusLabel.length === 0) {
					// Create label if it doesn't exist
					$statusLabel = $('<span class="hmm-status-label hmm-status-label-active">MAINTENANCE MODE: ACTIVE</span>');
					$wrapper.prepend($statusLabel);
				} else {
					$statusLabel.addClass('hmm-status-label-active').text('MAINTENANCE MODE: ACTIVE').show();
				}
			} else {
				// Hide label when inactive
				$statusLabel.remove();
			}

			// Update tooltip
			const title = isActive 
				? 'Maintenance Mode: ON (Click to disable)' 
				: 'Maintenance Mode: OFF (Click to enable)';
			$('#wp-admin-bar-hmm-heartbeat-indicator > .ab-item').attr('title', title);
			
			// Update hmmData for other parts of the plugin
			if (typeof hmmData !== 'undefined') {
				hmmData.isActive = isActive ? '1' : '0';
			}

			// Update settings page status if visible
			this.updateStatusDisplay();
		},

		/**
		 * Update status display on settings page
		 */
		updateStatusDisplay: function() {
			const $container = $('.hmm-heartbeat-container');
			if ($container.length) {
				const isActive = $container.data('maintenance-status') === '1';
				const $statusDisplay = $('#hmm-status-display');
				if ($statusDisplay.length) {
					const statusHtml = isActive 
						? '<span style="color: #ff0040;">ACTIVE</span>' 
						: '<span style="color: #00ff40;">INACTIVE</span>';
					$statusDisplay.html(statusHtml);
				}
			}
		},

		/**
		 * Poll for status changes (when settings page updates)
		 */
		pollStatus: function() {
			// Only poll on admin pages
			if (typeof pagenow === 'undefined' || pagenow !== 'tools_page_heartbeat-maintenance-mode') {
				return;
			}

			setInterval(function() {
				$.ajax({
					url: hmmData.ajaxUrl,
					type: 'POST',
					data: {
						action: 'hmm_get_status',
						nonce: hmmData.nonce
					},
					success: function(response) {
						if (response.success) {
							const isActive = response.data.status === 'active';
							HMMAdminBar.updateIndicator(isActive);
						}
					}
				});
			}, 2000); // Poll every 2 seconds when on settings page
		}
	};

	/**
	 * Initialize on document ready
	 */
	$(document).ready(function() {
		if ($('#wpadminbar').length) {
			HMMAdminBar.init();
		}
	});

	/**
	 * Re-initialize if admin bar is added dynamically
	 */
	$(document).on('wp-updates-notification-added', function() {
		HMMAdminBar.init();
	});

})(jQuery);

