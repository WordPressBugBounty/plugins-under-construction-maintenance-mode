(function($) {

    /** Help file download script **/

    $('.ucmm-wpbrigade-log-file').on('click', function(event) {

        event.preventDefault();

        $.ajax({

            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'ucmm_help',
                'help_nonce': mc_api.help_nonce
            },
            beforeSend: function() {
                $('.ucmm-log-file-sniper').show();
            },
            success: function(response) {

                $('.ucmm-log-file-sniper').hide();
                $('.ucmm-log-file-text').show();

				if ( globalThis.navigator.msSaveOrOpenBlob ) {
					const blob_object = new Blob( [ response ] );
					globalThis.navigator.msSaveBlob( blob_object, 'under-construction-log-' + new Date().toISOString() + '.txt' );
				} else {
					$( '<a />', {
						"download": 'under-construction-log-' + new Date().toISOString() + '.txt',
						"href": 'data:text/plain;charset=utf-8,' + encodeURIComponent( response ),
					} ).appendTo( "body" )
						.click( function() {
							$( this ).remove();
						} )[ 0 ].click();
				}

                setTimeout(function() {
                    $(".ucmm-log-file-text").fadeOut()
                }, 3000);
            }
        });

    });

    /** Help page sysinfo copy button **/

    let ucmmCopyResetTimeout = null;

    function ucmmCopyToClipboard(text) {
        if (navigator.clipboard && globalThis.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }

        return new Promise(function(resolve, reject) {
            const $textarea = $('.ucmm-help-sysinfo__textarea');

            if (!$textarea.length) {
                reject(new Error('System info textarea not found.'));
                return;
            }

            const textarea = $textarea[0];
            const previousFocus = document.activeElement;

            textarea.focus();
            textarea.select();
            textarea.setSelectionRange(0, textarea.value.length);

            try {
                if (document.execCommand('copy')) {
                    resolve();
                } else {
                    reject(new Error('Copy command was rejected.'));
                }
            } catch (error) {
                reject(error);
            } finally {
                if (previousFocus && typeof previousFocus.focus === 'function') {
                    previousFocus.focus();
                }
            }
        });
    }

    function ucmmResetCopyButton($btn) {
        const copyLabel = mc_api.copyLabel || 'Copy';

        $btn.removeClass('is-copied');
        $btn.find('.ucmm-help-sysinfo-copy__label').text(copyLabel);
        $btn.find('.ucmm-help-sysinfo-copy__tooltip').text(copyLabel);
        $btn.attr('aria-label', mc_api.copyAriaLabel || copyLabel);
    }

    $('.ucmm-help-sysinfo-copy').on('click', function(event) {
        event.preventDefault();

        const $btn = $(this);
        const text = $('.ucmm-help-sysinfo__textarea').val();

        if (!text) {
            return;
        }

        if (ucmmCopyResetTimeout) {
            clearTimeout(ucmmCopyResetTimeout);
            ucmmCopyResetTimeout = null;
        }

        ucmmCopyToClipboard(text).then(function() {
            const copiedLabel = mc_api.copiedLabel || 'Copied!';

            $btn.addClass('is-copied');
            $btn.find('.ucmm-help-sysinfo-copy__label').text(copiedLabel);
            $btn.find('.ucmm-help-sysinfo-copy__tooltip').text(copiedLabel);
            $btn.attr('aria-label', copiedLabel);

            ucmmCopyResetTimeout = setTimeout(function() {
                ucmmResetCopyButton($btn);
                ucmmCopyResetTimeout = null;
            }, 2000);
        });
    });

})(jQuery);
