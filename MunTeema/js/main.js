document.addEventListener('DOMContentLoaded', () => {

    const popup = document.getElementById('popup-overlay');
    const closeButton = document.getElementById('close-popup');


    const popupClosed = localStorage.getItem('popupClosed');


    if (!popupClosed) {

        setTimeout(() => {

            if (popup) {
                popup.style.display = 'flex';
            }

        }, 2000);

    }


    if (closeButton) {

        closeButton.addEventListener('click', () => {

            popup.style.display = 'none';


            localStorage.setItem('popupClosed', 'true');

        });

    }

});