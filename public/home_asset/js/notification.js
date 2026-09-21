document.addEventListener('DOMContentLoaded', function () {

    /* ============================================================
       ELEMENTS
       ============================================================ */

    const notificationBtn =
        document.getElementById('notificationBtn');

    const notificationDropdown =
        document.getElementById('notificationDropdown');

    const viewAllButton =
        document.getElementById('viewAllNotifications');

    const markAllReadButton =
        document.getElementById('markAllRead');

    const notificationCount =
        document.getElementById('notificationCount');

    const notificationDot =
        document.getElementById('notificationDot');


    /* ============================================================
       CSRF TOKEN
       ============================================================ */

    const csrfMeta =
        document.querySelector('meta[name="csrf-token"]');

    const csrfToken =
        csrfMeta
            ? csrfMeta.getAttribute('content')
            : null;


    /* ============================================================
       OPEN / CLOSE NOTIFICATION DROPDOWN
       ============================================================ */

    if (notificationBtn && notificationDropdown) {

        notificationBtn.addEventListener('click', function (event) {

            event.preventDefault();

            event.stopPropagation();

            notificationDropdown.classList.toggle('show');

        });


        notificationDropdown.addEventListener('click', function (event) {

            event.stopPropagation();

        });


        document.addEventListener('click', function (event) {

            if (
                !notificationDropdown.contains(event.target) &&
                !notificationBtn.contains(event.target)
            ) {

                notificationDropdown.classList.remove('show');

            }

        });

    }


    /* ============================================================
       VIEW ALL NOTIFICATIONS
       ============================================================ */

    if (viewAllButton && notificationDropdown) {

        viewAllButton.addEventListener('click', function (event) {

            event.preventDefault();

            event.stopPropagation();


            const expanded =
                notificationDropdown.classList.contains(
                    'notifications-expanded'
                );


            if (!expanded) {

                notificationDropdown.classList.add(
                    'notifications-expanded'
                );

                viewAllButton.textContent =
                    'Show less';

            } else {

                notificationDropdown.classList.remove(
                    'notifications-expanded'
                );

                viewAllButton.textContent =
                    'View all notifications';

            }

        });

    }


    /* ============================================================
       MARK ALL NOTIFICATIONS AS READ
       ============================================================ */

    if (markAllReadButton) {

        markAllReadButton.addEventListener(
            'click',
            async function (event) {

                event.preventDefault();

                event.stopPropagation();


                /* ====================================================
                   GET URL FROM BUTTON
                   ==================================================== */

                const markAllReadUrl =
                    markAllReadButton.dataset.url;


                console.log(
                    'Mark all read URL:',
                    markAllReadUrl
                );


                /* ====================================================
                   CHECK URL
                   ==================================================== */

                if (!markAllReadUrl) {

                    console.error(
                        'Mark all read URL is missing.'
                    );

                    alert(
                        'Notification URL is missing.'
                    );

                    return;

                }


                /* ====================================================
                   CHECK CSRF
                   ==================================================== */

                if (!csrfToken) {

                    console.error(
                        'CSRF token was not found.'
                    );

                    alert(
                        'CSRF token was not found. Please refresh the page.'
                    );

                    return;

                }


                /* ====================================================
                   DISABLE BUTTON
                   ==================================================== */

                markAllReadButton.disabled = true;

                markAllReadButton.textContent =
                    'Marking...';


                try {

                    /* ==================================================
                       SEND REQUEST
                       ================================================== */

                    const response = await fetch(
                        markAllReadUrl,
                        {
                            method: 'POST',

                            credentials: 'same-origin',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    csrfToken,

                                'X-Requested-With':
                                    'XMLHttpRequest'

                            },

                            body: JSON.stringify({})

                        }
                    );


                    /* ==================================================
                       READ RESPONSE
                       ================================================== */

                    const responseText =
                        await response.text();


                    console.log(
                        'Mark all read status:',
                        response.status
                    );

                    console.log(
                        'Mark all read response:',
                        responseText
                    );


                    /* ==================================================
                       ERROR RESPONSE
                       ================================================== */

                    if (!response.ok) {

                        throw new Error(
                            'HTTP ' +
                            response.status +
                            ': ' +
                            responseText
                        );

                    }


                    /* ==================================================
                       PARSE JSON
                       ================================================== */

                    let data;

                    try {

                        data =
                            JSON.parse(responseText);

                    } catch (error) {

                        throw new Error(
                            'Invalid JSON response from Laravel: ' +
                            responseText
                        );

                    }


                    /* ==================================================
                       CHECK SUCCESS
                       ================================================== */

                    if (!data.success) {

                        throw new Error(
                            data.message ||
                            'Unable to mark notifications as read.'
                        );

                    }


                    /* ==================================================
                       UPDATE COUNT
                       ================================================== */

                    if (notificationCount) {

                        notificationCount.textContent =
                            '0 unread';

                    }


                    /* ==================================================
                       REMOVE RED BELL DOT
                       ================================================== */

                    const currentDot =
                        document.getElementById(
                            'notificationDot'
                        );

                    if (currentDot) {

                        currentDot.remove();

                    }


                    /* ==================================================
                       REMOVE UNREAD CLASS
                       ================================================== */

                    document
                        .querySelectorAll(
                            '.notification-item.unread'
                        )
                        .forEach(function (item) {

                            item.classList.remove(
                                'unread'
                            );

                        });


                    /* ==================================================
                       REMOVE INDIVIDUAL UNREAD DOTS
                       ================================================== */

                    document
                        .querySelectorAll(
                            '.notification-item-unread'
                        )
                        .forEach(function (dot) {

                            dot.remove();

                        });


                    /* ==================================================
                       REMOVE BUTTON
                       ================================================== */

                    markAllReadButton.remove();


                    console.log(
                        'All notifications marked as read successfully.'
                    );

                }


                /* ======================================================
                   ERROR
                   ====================================================== */

                catch (error) {

                    console.error(
                        'MARK ALL READ ERROR:',
                        error
                    );


                    markAllReadButton.disabled =
                        false;

                    markAllReadButton.textContent =
                        'Mark all read';


                    alert(
                        'Unable to mark notifications as read.\n\n' +
                        error.message
                    );

                }

            }
        );

    }

});