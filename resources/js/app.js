import './bootstrap';

document.querySelectorAll('[data-action="delete"]').forEach(element => {
    element.addEventListener('click', (e) => {
        e.preventDefault();
        const url = element.href;

        fetch( url, {
            method: 'POST',
            headers: {
                'content-type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                _method: 'DELETE'
            })
        }).then(response => {
            return response.json();
        }).then( data => {
            if( data.success){
                element.closest('tr').remove();
            } else {
                alert(data.message || 'An error occurred while deleting the task.');
            }
        });
    });
});


document.querySelectorAll('[name="completed_checkbox"]').forEach(element => {
    element.addEventListener('change', (e) => {
        e.preventDefault();
        const url = element.getAttribute('data-url');
        
        // previous state is simply the inverse of the current state.
        const prevChecked = !element.checked;

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ _method: 'PUT' })
        }).then(response => {
            if (!response.ok) 
                throw new Error('Network response was not ok');
            return response.json();
        }).then(data => {
            if (data.success) {
                element.closest('tr').setAttribute('data-completed', data.is_completed ? 'true' : 'false');
                element.checked = !!data.is_completed;
            } else {
                element.checked = prevChecked;
                alert(data.message || 'An error occurred while updating the task.');
            }
        }).catch(() => {
            element.checked = prevChecked;
        });
    });
});

// All Tasks
document.querySelector('button[data-filter-action="all"]').addEventListener('click', (e) => {
    e.preventDefault();

    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = '';
    });
});

// Uncompleted
document.querySelector('button[data-filter-action="completed"]').addEventListener('click', (e) => {
    e.preventDefault();

    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.getAttribute('data-completed') === 'true' ? '' : 'none';
    });
});

// Completed
document.querySelector('button[data-filter-action="uncompleted"]').addEventListener('click', (e) => {
    e.preventDefault();

    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.getAttribute('data-completed') === 'false' ? '' : 'none';
    });
});