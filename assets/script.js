jQuery(document).ready(function ($) {
    // Initialize WhatsApp Chat Button
    var whatsappChat = {
        init: function () {
            this.bindEvents()
            this.checkMobileDevice()
        },

        bindEvents: function () {
            $('#whatsapp-chat-button').on('click', this.openWhatsApp)

            // Add keyboard accessibility
            $('#whatsapp-chat-button').on('keypress', function (e) {
                if (e.which === 13 || e.which === 32) { // Enter or Space key
                    e.preventDefault()
                    whatsappChat.openWhatsApp()
                }
            })

            // Add focus for accessibility
            $('#whatsapp-chat-button').attr('tabindex', '0')
            $('#whatsapp-chat-button').attr('role', 'button')
            $('#whatsapp-chat-button').attr('aria-label', whatsapp_chat.button_text)
        },

        openWhatsApp: function () {
            var number = whatsapp_chat.number.replace(/\D/g, '') // Remove non-digits
            var message = encodeURIComponent(whatsapp_chat.message)
            var url

            if (whatsappChat.isMobile()) {
                // Mobile devices - use WhatsApp app
                url = 'whatsapp://send?phone=' + number + '&text=' + message
            } else {
                // Desktop - use WhatsApp Web
                url = 'https://api.whatsapp.com/send?phone=' + number + '&text=' + message
            }

            // Open in new window/tab
            // window.open(url, '_blank')

            // Track click event (if Google Analytics is available)
            if (typeof gtag !== 'undefined') {
                gtag('event', 'whatsapp_click', {
                    event_category: 'engagement',
                    event_label: 'WhatsApp Chat Button'
                })
            }
        },

        isMobile: function () {
            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
        },

        checkMobileDevice: function () {
            if (this.isMobile()) {
                $('#whatsapp-chat-button').addClass('mobile-device')
            }
        }
    }

    // Initialize if button exists and chat is enabled
    if ($('#whatsapp-chat-button').length && whatsapp_chat.enabled === '1') {
        whatsappChat.init()
    }

    // Add smooth scroll effect when button appears
    $(window).on('scroll', function () {
        var scrollTop = $(window).scrollTop()
        var button = $('#whatsapp-chat-button')

        if (scrollTop > 100) {
            button.addClass('show')
        } else {
            button.removeClass('show')
        }
    })

    // Add entrance animation
    setTimeout(function () {
        $('#whatsapp-chat-button').addClass('animate-in')
    }, 1000)

    // Check if WhatsApp chat is enabled
    if (whatsapp_chat.enabled !== '1' || !whatsapp_chat.number) {
        return
    }

    // Create chat window HTML
    var chatWindowHtml = `
        <div id="whatsapp-chat-window" class="whatsapp-chat-window-${whatsapp_chat.position}">
            <div class="whatsapp-chat-header">
                <div class="whatsapp-chat-header-content">
                    <div class="whatsapp-admin-avatar">
                        ${whatsapp_chat.admin_avatar ?
            `<img src="${whatsapp_chat.admin_avatar}" alt="${whatsapp_chat.admin_name}" />` :
            `<div class="default-avatar">${whatsapp_chat.admin_name.charAt(0).toUpperCase()}</div>`
        }
                    </div>
                    <div class="whatsapp-admin-info">
                        <h3>${whatsapp_chat.admin_name}</h3>
                        <span class="whatsapp-status">Online</span>
                    </div>
                </div>
                <button class="whatsapp-chat-close">&times;</button>
            </div>
            <div class="whatsapp-chat-body">
                <div class="whatsapp-chat-message">
                    <div class="whatsapp-message-avatar">
                        ${whatsapp_chat.admin_avatar ?
            `<img src="${whatsapp_chat.admin_avatar}" alt="${whatsapp_chat.admin_name}" />` :
            `<div class="default-avatar-small">${whatsapp_chat.admin_name.charAt(0).toUpperCase()}</div>`
        }
                    </div>
                    <div class="whatsapp-message-content">
                        <div class="whatsapp-message-text">${whatsapp_chat.greeting_message}</div>
                        ${whatsapp_chat.show_timestamp === '1' ?
            `<div class="whatsapp-message-time">${new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</div>` :
            ''
        }
                    </div>
                </div>
                <form class="whatsapp-chat-form" id="whatsapp-chat-form">
                    <textarea
                        class="whatsapp-chat-input"
                        id="whatsapp-message-input"
                        placeholder="Type your message here..."
                        rows="3"
                    >${whatsapp_chat.message}</textarea>
                    <button type="submit" class="whatsapp-chat-send">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <path d="M2 21L23 12L2 3V10L17 12L2 14V21Z" fill="currentColor"/>
                        </svg>
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    `

    // Append chat window to body
    $('body').append(chatWindowHtml)

    var $chatButton = $('#whatsapp-chat-button')
    var $chatWindow = $('#whatsapp-chat-window')
    var $messageInput = $('#whatsapp-message-input')
    var $closeButton = $('.whatsapp-chat-close')

    // Show chat window when button is clicked
    $chatButton.on('click', function (e) {
        e.preventDefault()
        e.stopPropagation()

        if ($chatWindow.hasClass('show')) {
            hideChatWindow()
        } else {
            showChatWindow()
        }
    })

    // Hide chat window when close button is clicked
    $closeButton.on('click', function (e) {
        e.preventDefault()
        e.stopPropagation()
        hideChatWindow()
    })

    // Handle form submission
    $('#whatsapp-chat-form').on('submit', function (e) {
        e.preventDefault()

        var message = $messageInput.val().trim()
        if (!message) {
            message = whatsapp_chat.message
        }

        // Format WhatsApp URL
        var whatsappUrl = formatWhatsAppUrl(whatsapp_chat.number, message)

        // Open WhatsApp
        window.open(whatsappUrl, '_blank')

        // Hide chat window
        hideChatWindow()
    })

    // Hide chat window when clicking outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#whatsapp-chat-window, #whatsapp-chat-button').length) {
            hideChatWindow()
        }
    })

    // Prevent chat window from closing when clicking inside it
    $chatWindow.on('click', function (e) {
        e.stopPropagation()
    })

    // Handle escape key
    $(document).on('keydown', function (e) {
        if (e.keyCode === 27 && $chatWindow.hasClass('show')) { // Escape key
            hideChatWindow()
        }
    })

    // Functions
    function showChatWindow() {
        $chatWindow.addClass('show')
        $messageInput.focus()

        // Add body class to prevent scrolling if needed
        $('body').addClass('whatsapp-chat-open')
    }

    function hideChatWindow() {
        $chatWindow.removeClass('show')
        $('body').removeClass('whatsapp-chat-open')
    }

    function formatWhatsAppUrl(number, message) {
        // Clean the phone number (remove spaces, dashes, etc.)
        var cleanNumber = number.replace(/[^\d+]/g, '')

        // Encode the message for URL
        var encodedMessage = encodeURIComponent(message)

        // Check if it's mobile device
        var isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)

        if (isMobile) {
            // Use WhatsApp mobile app URL
            return `whatsapp://send?phone=${cleanNumber}&text=${encodedMessage}`
        } else {
            // Use WhatsApp Web URL
            return `https://api.whatsapp.com/send?phone=${cleanNumber}&text=${encodedMessage}`
        }
    }

    // Auto-resize textarea
    $messageInput.on('input', function () {
        this.style.height = 'auto'
        this.style.height = Math.min(this.scrollHeight, 200) + 'px'
    })

    // Apply dynamic styles based on admin settings
    function applyDynamicStyles() {
        var customStyles = `
            <style id="whatsapp-dynamic-styles">
                .whatsapp-chat-icon {
                    background: ${whatsapp_chat.button_color} !important;
                }
                .whatsapp-chat-header {
                    background: ${whatsapp_chat.header_color} !important;
                }
                #whatsapp-chat-window {
                    width: ${whatsapp_chat.window_width}px !important;
                    border-radius: ${whatsapp_chat.corner_radius}px !important;
                }
                .whatsapp-chat-header {
                    border-radius: ${whatsapp_chat.corner_radius}px ${whatsapp_chat.corner_radius}px 0 0 !important;
                }
                ${whatsapp_chat.custom_css}
            </style>
        `
        $('head').append(customStyles)
    }

    // Apply styles when script loads
    applyDynamicStyles()

    // Add some entrance animation delay
    setTimeout(function () {
        $chatButton.addClass('loaded')
    }, 500)
})