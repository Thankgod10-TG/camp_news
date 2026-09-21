document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.like-post-btn').forEach(function (button) {

        button.addEventListener('click', function () {

            if (this.dataset.loading === 'true') {
                return;
            }

            const postId = this.dataset.postId;
            const likeUrl = this.dataset.likeUrl;
            const icon = this.querySelector('i');
            const likesCount = document.getElementById(
                'likes-count-' + postId
            );

            this.dataset.loading = 'true';

            fetch(likeUrl, {
                method: 'POST',

                headers: {
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    ).getAttribute('content'),

                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },

                credentials: 'same-origin'
            })
            .then(response => {

                if (!response.ok) {
                    throw new Error(
                        'Like request failed: ' + response.status
                    );
                }

                return response.json();
            })
            .then(data => {

                if (!data.success) {
                    return;
                }

                /* Update number */
                if (likesCount) {
                    likesCount.textContent =
                        Number(data.likes).toLocaleString();
                }


                /* USER LIKED */
                if (data.liked) {

                    icon.classList.remove('ti-heart');
                    icon.classList.add('ti-heart-filled');

                    this.style.color = '#C8102E';

                    this.dataset.liked = 'true';

                    this.setAttribute(
                        'aria-label',
                        'Unlike this post'
                    );

                }


                /* USER UNLIKED */
                else {

                    icon.classList.remove('ti-heart-filled');
                    icon.classList.add('ti-heart');

                    this.style.color = 'outline';

                    this.dataset.liked = 'false';

                    this.setAttribute(
                        'aria-label',
                        'Like this post'
                    );
                }

            })
            .catch(error => {

                console.error('Like error:', error);

            })
            .finally(() => {

                this.dataset.loading = 'false';

            });
 

        });


    });
                  if (event.persisted) {
        window.location.reload();
    }

});