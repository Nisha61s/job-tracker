$(function () {
    const textRender = $.fn.dataTable.render.text();

    const table = $('#applicationsTable').DataTable({
        ajax: 'api/applications_list.php',
        order: [[4, 'desc']],
        columns: [
            { data: 'company', render: textRender },
            { data: 'job_title', render: textRender },
            { data: 'location', render: textRender, defaultContent: '' },
            {
                data: 'status',
                render: function (status) {
                    return '<span class="badge badge-' + status + '">' + status + '</span>';
                }
            },
            { data: 'applied_on' },
            { data: 'notes', render: textRender, defaultContent: '' },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                render: function (id) {
                    return '<button type="button" class="btn-delete" data-id="' + id + '">Delete</button>';
                }
            }
        ]
    });

    // Default the date field to today
    function setToday() {
        $('#applied_on').val(new Date().toISOString().slice(0, 10));
    }
    setToday();

    function showMessage(text, type) {
        $('#formMessage')
            .removeClass('alert-error alert-success')
            .addClass('alert-' + type)
            .text(text)
            .prop('hidden', false);
    }

    // Add application
    $('#applicationForm').on('submit', function (event) {
        event.preventDefault();

        if ($('#company').val().trim() === '' || $('#job_title').val().trim() === '') {
            showMessage('Company and job title are required.', 'error');
            return;
        }

        $.ajax({
            url: 'api/application_save.php',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json'
        })
        .done(function () {
            $('#applicationForm')[0].reset();
            setToday();
            showMessage('Application added.', 'success');
            table.ajax.reload(null, false);
        })
        .fail(function (xhr) {
            const errors = xhr.responseJSON && xhr.responseJSON.errors
                ? xhr.responseJSON.errors
                : ['Something went wrong. Please try again.'];
            showMessage(errors.join(' '), 'error');
        });
    });

    // Delete application
    $('#applicationsTable').on('click', '.btn-delete', function () {
        if (!confirm('Delete this application?')) {
            return;
        }
        $.post('api/application_delete.php', { id: $(this).data('id') }, null, 'json')
            .done(function () {
                table.ajax.reload(null, false);
            });
    });
});