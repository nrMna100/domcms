window.feedStatusInterval = null;

function startFeedStatusChecker() {
    // Stop any existing checker
    if (window.feedStatusInterval) {
        clearInterval(window.feedStatusInterval);
        window.feedStatusInterval = null;
    }

    if (!document.getElementById('feedStatus')) {
        return;
    }

    function checkStatus() {
        fetch('/api/feed-generation-status')
            .then((response) => response.json())
            .then((data) => {
                const updateFeedsButton = document.getElementById('updateFeedsButton');
                const feedStatus = document.getElementById('feedStatus');

                if (data.is_running) {
                    document.getElementById('generationStartedAt').innerHTML = data.started_at;
                    document.getElementById('generationDuration').innerHTML = data.duration;

                    feedStatus.style.display = 'block';
                    if (updateFeedsButton) updateFeedsButton.disabled = true;
                } else {
                    if (feedStatus) feedStatus.style.display = 'none';
                    if (updateFeedsButton) updateFeedsButton.disabled = false;
                }
            })
            .catch((error) => console.error('Status check failed:', error));
    }

    checkStatus();
    window.feedStatusInterval = setInterval(checkStatus, 1000);
}

document.addEventListener('DOMContentLoaded', startFeedStatusChecker);
document.addEventListener('turbo:load', startFeedStatusChecker);
