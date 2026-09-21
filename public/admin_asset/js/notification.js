
        document.addEventListener('DOMContentLoaded', function () {

            const viewAllButton =
                document.getElementById('viewAllNotifications');

            const notificationDropdown =
                document.getElementById('adminNotificationDropdown');


            if (viewAllButton && notificationDropdown) {

                viewAllButton.addEventListener('click', function (event) {

                    /*
                    |--------------------------------------------------------------------------
                    | Prevent Bootstrap dropdown from closing
                    |--------------------------------------------------------------------------
                    */

                    event.preventDefault();

                    event.stopPropagation();


                    /*
                    |--------------------------------------------------------------------------
                    | Check current state
                    |--------------------------------------------------------------------------
                    */

                    const isExpanded =
                        notificationDropdown.classList.contains(
                            'notifications-expanded'
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | Get hidden notifications
                    |--------------------------------------------------------------------------
                    */

                    const extraNotifications =
                        notificationDropdown.querySelectorAll(
                            '.notification-extra'
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | EXPAND
                    |--------------------------------------------------------------------------
                    */

                    if (!isExpanded) {

                        extraNotifications.forEach(function (notification) {

                            notification.classList.remove('d-none');

                        });


                        notificationDropdown.classList.add(
                            'notifications-expanded'
                        );


                        viewAllButton.innerHTML =
                            'Show less';


                    /*
                    |--------------------------------------------------------------------------
                    | COLLAPSE
                    |--------------------------------------------------------------------------
                    */

                    } else {

                        extraNotifications.forEach(function (notification) {

                            notification.classList.add('d-none');

                        });


                        notificationDropdown.classList.remove(
                            'notifications-expanded'
                        );


                        viewAllButton.innerHTML =
                            'View all notifications';

                    }

                });

            }

        });

