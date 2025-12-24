function toggleTaskStatus(taskId, btnElement) {
    const originalText = btnElement.innerText;
    btnElement.innerText = "Updating...";
    btnElement.disabled = true;

    fetch('backend/ajax_handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            action: 'update_status',
            task_id: taskId
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI
                if (data.new_status === 'COMPLETED') {
                    btnElement.innerText = "Reopen Task";
                    btnElement.classList.remove('btn-success');
                    btnElement.classList.add('btn-warning');

                    // If there's a badge on the page, update it
                    const badge = document.querySelector('.status-badge');
                    if (badge) {
                        badge.innerText = 'COMPLETED';
                        badge.classList.remove('status-pending');
                        badge.classList.add('status-completed');
                    }
                } else {
                    btnElement.innerText = "Mark as Completed";
                    btnElement.classList.remove('btn-warning');
                    btnElement.classList.add('btn-success');

                    const badge = document.querySelector('.status-badge');
                    if (badge) {
                        badge.innerText = 'PENDING';
                        badge.classList.remove('status-completed');
                        badge.classList.add('status-pending');
                    }
                }
            } else {
                alert(data.error);
                btnElement.innerText = originalText;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
            btnElement.innerText = originalText;
        })
        .finally(() => {
            btnElement.disabled = false;
        });
}
