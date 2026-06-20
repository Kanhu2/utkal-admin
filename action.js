$(document).ready(function () {

    $('#addProjectConsultancyForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#saveProjectConsultancy');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);

        if ($('#edit_id').val() != '') {
            formData.append('action', 'edit_project_consultancy');
        } else {
            formData.append('action', 'save_project_consultancy');
        }

        // formData.append('action', 'save_project_consultancy');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false);

                    if ($('#edit_id').val() != '') {
                        saveBtn.html('Update Record');
                    } else {
                        saveBtn.html('Save Record');
                    }

                    return;
                }

                Swal.fire('Success', res.message, 'success').then(() => {
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false);

                if ($('#edit_id').val() != '') {
                    saveBtn.html('Update Record');
                } else {
                    saveBtn.html('Save Record');
                }
            }
        });
    });

    $('#addPublicationJournalForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#savePublicationJournal');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);

        if ($('#edit_id').val() != '') {
            formData.append('action', 'edit_publication_journal');
        } else {
            formData.append('action', 'save_publication_journal');
        }
        // formData.append('action', 'save_publication_journal');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false);

                    if ($('#edit_id').val() != '') {
                        saveBtn.html('Update Record');
                    } else {
                        saveBtn.html('Save Record');
                    }

                    return;
                }

                Swal.fire('Success', res.message, 'success').then(() => {
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false);

                if ($('#edit_id').val() != '') {
                    saveBtn.html('Update Record');
                } else {
                    saveBtn.html('Save Record');
                }
            }
        });
    });

    $('#addPublicationBookForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#savePublicationBook');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_publication_book');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addPublicationBookForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

    $('#addConferenceProceedingsForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#saveConferenceProceedings');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_conference_proceedings');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addConferenceProceedingsForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

    $('#addPolicyDocumentsForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#savePolicyDocuments');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_policy_documents');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addPolicyDocumentsForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

    $('#addPatentProductForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#savePatentProduct');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_patent_product');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addPatentProductForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

    $('#addEContentsForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#saveEContents');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_e_contents');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addEContentsForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

    $('#addAwardsForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#saveAwards');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_awards');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addAwardsForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

    $('#addFellowshipForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#saveFellowship');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_fellowship');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addFellowshipForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

    $('#addResearchFellowsForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#saveResearchFellows');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_research_fellows');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addResearchFellowsForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

    $('#addWorkshopForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#saveWorkshop');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_workshop');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addWorkshopForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

    $('#addResearchCollaborationsMouForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#saveResearchCollaborationsMou');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_research_collaborations_mou');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addResearchCollaborationsMouForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

    $('#addResearchCollaborationsExForm').submit(function (e) {
        e.preventDefault();

        $('.error-message').text('');

        const saveBtn = $('#saveResearchCollaborationsEx');
        saveBtn.prop('disabled', true).html('Submitting...');

        const formData = new FormData(this);
        formData.append('action', 'save_research_collaborations_ex');

        $.ajax({
            url: 'actionForm.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                if (!res.success) {
                    Swal.fire('Validation Error', res.message || 'Please check your details.', 'error');
                    saveBtn.prop('disabled', false).html('Save Record');
                    return;
                }

                // $('#backend_result').html(res.html).show();
                Swal.fire('Success', res.message, 'success').then(() => {
                    // $('#addResearchCollaborationsExForm')[0].reset();
                    location.reload();
                    saveBtn.prop('disabled', false).html('Save Record');
                });
            },
            error: function () {
                Swal.fire('Error', 'Backend request failed. Please try again.', 'error');
                saveBtn.prop('disabled', false).html('Save Record');
            }
        });
    });

});