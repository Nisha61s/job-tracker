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
                    return '<button type="button" class="btn-edit" data-id="' + id + '">Edit</button> ' +
                           '<button type="button" class="btn-delete" data-id="' + id + '">Delete</button>';
                }
            }
        ]
    });

    function setToday() {
        $('#applied_on').val(new Date().toISOString().slice(0, 10));
    }

    function showMessage(text, type) {
        $('#formMessage')
            .removeClass('alert-error alert-success')
            .addClass('alert-' + type)
            .text(text)
            .prop('hidden', false);
    }

    // Put the form back into "add" mode
    function resetForm() {
        $('#applicationForm')[0].reset();
        $('#app_id').val('');
        $('#formTitle').text('Add application');
        $('#submitBtn').text('Add application');
        $('#cancelEdit').prop('hidden', true);
        setToday();
    }

    setToday();

    // Add or update
    $('#applicationForm').on('submit', function (event) {
        event.preventDefault();

        if ($('#company').val().trim() === '' || $('#job_title').val().trim() === '') {
            showMessage('Company and job title are required.', 'error');
            return;
        }

        const wasEditing = $('#app_id').val() !== '';

        $.ajax({
            url: 'api/application_save.php',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json'
        })
        .done(function () {
            resetForm();
            showMessage(wasEditing ? 'Application updated.' : 'Application added.', 'success');
            table.ajax.reload(null, false);
        })
        .fail(function (xhr) {
            const errors = xhr.responseJSON && xhr.responseJSON.errors
                ? xhr.responseJSON.errors
                : ['Something went wrong. Please try again.'];
            showMessage(errors.join(' '), 'error');
        });
    });

    // Edit: load the row into the form
    $('#applicationsTable').on('click', '.btn-edit', function () {
        const row = table.row($(this).closest('tr')).data();

        $('#app_id').val(row.id);
        $('#company').val(row.company);
        $('#job_title').val(row.job_title);
        $('#location').val(row.location || '');
        $('#job_url').val(row.job_url || '');
        $('#status').val(row.status);
        $('#applied_on').val(row.applied_on);
        $('#notes').val(row.notes || '');

        $('#formTitle').text('Edit application');
        $('#submitBtn').text('Save changes');
        $('#cancelEdit').prop('hidden', false);
        $('#formMessage').prop('hidden', true);

        $('html, body').animate({ scrollTop: $('#applicationForm').offset().top - 80 }, 200);
    });

    $('#cancelEdit').on('click', resetForm);

    // Delete
    $('#applicationsTable').on('click', '.btn-delete', function () {
        const id = $(this).data('id');

        if (!confirm('Delete this application?')) {
            return;
        }

        $.post('api/application_delete.php', {id: id,csrf_token: $('input[name="csrf_token"]').val()
        }, null, 'json')
            .done(function () {
                if (String($('#app_id').val()) === String(id)) {
                    resetForm();
                }
                table.ajax.reload(null, false);
            });
    });
});