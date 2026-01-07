jQuery(document).ready(function ($) {
    let mediaUploader

    // Handle avatar upload
    $('.upload-avatar-button').click(function (e) {
        e.preventDefault()

        if (mediaUploader) {
            mediaUploader.open()
            return
        }

        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose Admin Avatar',
            button: {
                text: 'Choose Avatar'
            },
            multiple: false,
            library: {
                type: 'image'
            }
        })

        mediaUploader.on('select', function () {
            const attachment = mediaUploader.state().get('selection').first().toJSON()
            $('#whatsapp_chat_admin_avatar').val(attachment.url)

            // Update preview
            $('.avatar-preview').html(
                '<img src="' + attachment.url + '" alt="Admin Avatar" style="max-width: 80px; height: auto; border-radius: 50%; margin-bottom: 10px;" />'
            )

            // Add remove button if it doesn't exist
            if ($('.remove-avatar-button').length === 0) {
                $('.upload-avatar-button').after('<button type="button" class="button remove-avatar-button">Remove Avatar</button>')
            }
        })

        mediaUploader.open()
    })

    // Handle avatar removal
    $(document).on('click', '.remove-avatar-button', function (e) {
        e.preventDefault()
        $('#whatsapp_chat_admin_avatar').val('')
        $('.avatar-preview').html(
            '<div style="width: 80px; height: 80px; background: #f0f0f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; color: #666;">No Avatar</div>'
        )
        $(this).remove()
    })

    // Real-time preview updates
    function updatePreview() {
        const buttonColor = $('input[name="whatsapp_chat_button_color"]').val()
        const buttonSize = $('select[name="whatsapp_chat_button_size"]').val()

        let size = '60px'
        if (buttonSize === 'small') size = '50px'
        else if (buttonSize === 'large') size = '70px'

        $('.whatsapp-chat-preview div').first().css({
            'background': buttonColor,
            'width': size,
            'height': size
        })
    }

    // Update preview on color change
    $('input[name="whatsapp_chat_button_color"], select[name="whatsapp_chat_button_size"]').change(updatePreview)

    // Form submission with tab-specific handling
    $('#whatsapp-settings-form').submit(function (e) {
        const currentTab = $('input[name="current_tab"]').val()
        const submitButton = $(this).find('input[type="submit"]')
        const originalText = submitButton.val()

        // Disable non-relevant inputs before submission
        const tabSettings = {
            'basic': ['whatsapp_chat_number', 'whatsapp_chat_message', 'whatsapp_chat_position',
                'whatsapp_chat_enabled', 'whatsapp_chat_button_text', 'whatsapp_chat_admin_name',
                'whatsapp_chat_admin_avatar'],
            'appearance': ['whatsapp_chat_header_color', 'whatsapp_chat_button_color', 'whatsapp_chat_button_size',
                'whatsapp_chat_corner_radius', 'whatsapp_chat_shadow_intensity', 'whatsapp_chat_animation_style'],
            'window': ['whatsapp_chat_window_theme', 'whatsapp_chat_greeting_message',
                'whatsapp_chat_show_timestamp', 'whatsapp_chat_window_width'],
            'advanced': ['whatsapp_chat_show_on_mobile', 'whatsapp_chat_show_on_desktop',
                'whatsapp_chat_delay_seconds', 'whatsapp_chat_hide_on_pages', 'whatsapp_chat_custom_css']
        }

        // Disable inputs that are not part of current tab
        const currentTabSettings = tabSettings[currentTab] || tabSettings['basic']
        const allSettings = Object.values(tabSettings).flat()

        allSettings.forEach(function (setting) {
            if (!currentTabSettings.includes(setting)) {
                $(`[name="${setting}"]`).prop('disabled', true)
            }
        })

        submitButton.prop('disabled', true).val('Saving...')

        // Re-enable all inputs after a short delay (form will submit by then)
        setTimeout(function () {
            allSettings.forEach(function (setting) {
                $(`[name="${setting}"]`).prop('disabled', false)
            })
        }, 100)

        // Show success notification after form submission
        setTimeout(function () {
            submitButton.prop('disabled', false).val(originalText)
            showNotification('Settings saved successfully!', 'success')
        }, 1000)
    })

    // Notification system
    function showNotification(message, type) {
        const notification = $(`
            <div class="whatsapp-notification ${type}">
                <span class="notification-icon">${type === 'success' ? '✓' : '⚠'}</span>
                <span class="notification-message">${message}</span>
                <span class="notification-close">&times;</span>
            </div>
        `)

        $('body').append(notification)

        setTimeout(() => {
            notification.addClass('show')
        }, 100)

        setTimeout(() => {
            notification.removeClass('show')
            setTimeout(() => notification.remove(), 300)
        }, 3000)

        notification.find('.notification-close').click(() => {
            notification.removeClass('show')
            setTimeout(() => notification.remove(), 300)
        })
    }

    // Add notification CSS
    const notificationCSS = `
        <style>
        .whatsapp-notification {
            position: fixed;
            top: 50px;
            right: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateX(400px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 999999;
            min-width: 250px;
        }

        .whatsapp-notification.show {
            transform: translateX(0);
            opacity: 1;
        }

        .whatsapp-notification.success {
            border-left: 4px solid #25D366;
        }

        .whatsapp-notification.error {
            border-left: 4px solid #e74c3c;
        }

        .notification-icon {
            font-size: 18px;
            font-weight: bold;
            color: #25D366;
        }

        .notification-message {
            flex: 1;
            font-size: 14px;
            color: #333;
        }

        .notification-close {
            cursor: pointer;
            font-size: 18px;
            color: #999;
            font-weight: bold;
            line-height: 1;
        }

        .notification-close:hover {
            color: #333;
        }
        </style>
    `

    $('head').append(notificationCSS)

    // Range slider real-time update
    $('input[type="range"]').on('input', function () {
        $(this).next('output').text($(this).val() + 'px')
    })

    // Modern toggle switches
    function modernizeToggles() {
        $('input[type="checkbox"]').each(function () {
            if (!$(this).hasClass('modernized')) {
                const wrapper = $('<div class="modern-toggle"></div>')
                const slider = $('<span class="toggle-slider"></span>')
                $(this).addClass('modernized').wrap(wrapper).after(slider)
            }
        })
    }

    modernizeToggles()

    // Add modern styling for toggles
    const toggleCSS = `
        <style>
        .modern-toggle {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .modern-toggle input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .toggle-slider {
            background-color: #25D366;
        }

        input:checked + .toggle-slider:before {
            transform: translateX(26px);
        }
        </style>
    `

    $('head').append(toggleCSS)
})