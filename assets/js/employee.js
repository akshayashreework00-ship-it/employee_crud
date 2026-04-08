$(document).ready(function () {

    let deleteId = null;
    let deleteRow = null;

    //INITIALIZE DATATABLE 
    var rowCount = $("#employeeTable tbody tr").length;
    $('#employeeTable').DataTable({
        pageLength: 10,
        lengthChange: false,
        searching: true,
        ordering: true,
        paging: rowCount > 10,
        info: rowCount > 10
    });

    //DELETE 
    $(document).on("click", ".deleteBtn", function () {

        deleteRow = $(this).closest("tr");
        deleteId = deleteRow.data("id");

        var deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        deleteModal.show();
    });

    $("#confirmDeleteBtn").click(function () {

        $.ajax({
            url: deleteUrl + "/" + deleteId,
            method: "POST",
            dataType: "json",

            success: function (res) {
                if (res.status === "success") {

                    deleteRow.remove();
                    updateSerialNumbers();

                    var modal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
                    modal.hide();

                    if ($("#employeeTable tbody tr").length === 0) {
                        location.reload();
                    }
                }
            }
        });
    });

    //EDIT 
    $(document).on("click", ".editBtn", function () {

        $("#employee_id").val($(this).data("id"));
        $("#first_name").val($(this).data("first"));
        $("#last_name").val($(this).data("last"));
        $("#age").val($(this).data("age"));
        $("#email_id").val($(this).data("email"));
        $("#desigination").val($(this).data("des"));
        $("#contact_no").val($(this).data("contact"));
        $("#city").val($(this).data("city"));

        $("#addEmployeeModalLabel").text("Update Employee");
        $("#employeeForm button[type='submit']").text("Update");

        var modal = new bootstrap.Modal(document.getElementById('addEmployeeModal'));
        modal.show();
    });

    //RESET FORM FOR ADD 
    $("[data-bs-target='#addEmployeeModal']").click(function () {

        $("#employeeForm")[0].reset();
        $("#employee_id").val("");

        $("#addEmployeeModalLabel").text("Add Employee");
        $("#employeeForm button[type='submit']").text("Save");
    });

    //ADD / UPDATE 
    $("#employeeForm").submit(function (e) {
        e.preventDefault();

        let formData = $(this).serialize();
        let id = $("#employee_id").val();
        let url = id ? updateUrl + "/" + id : storeUrl;

        $.ajax({
            url: url,
            method: "POST",
            data: formData,
            dataType: "json",

            success: function (res) {
                if (res.status === "success") {

                    if (id) {
                        $("#formMessage").html(
                            '<div class="alert alert-success">Employee Updated Successfully</div>'
                        );
                    } else {
                        $("#formMessage").html(
                            '<div class="alert alert-success">Employee Added Successfully</div>'
                        );
                    }

                    setTimeout(function () {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('addEmployeeModal'));
                        modal.hide();

                        location.reload();
                    }, 1000);

                } else {
                    $("#formMessage").html(
                        '<div class="alert alert-danger">Something went wrong</div>'
                    );
                }
            }
        });
    });

    //UPDATE SERIAL NUMBERS 
    function updateSerialNumbers() {
        $("#employeeTable tbody tr").each(function (index) {
            $(this).find(".serial").text(index + 1);
        });
    }

});