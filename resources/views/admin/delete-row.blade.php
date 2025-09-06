
<script>
    function deleteRow(id, table) {
        swal({
            title: "Are you sure?",
            text: "This action will permanently delete the Data.",
            icon: "warning",
            buttons: ["Cancel", "Yes, delete it!"],
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: '/admin/delete-row',
                    type: 'POST',
                    data: {
                        id: id,
                        table: table,
                        _token: '{{ csrf_token() }}', 
                    },
                    success: function (response) {
                        if (response.status === 200) { 
                            swal("Deleted!", response.message, "success");
                             setTimeout(() => {
                                window.location.href = window.location.href;
                            }, 1000);
                        } else {
                            swal("Error!", response.message, "error");
                        }
                    },
                    error: function (xhr) {
                        swal("Error!", "An unexpected error occurred.", "error");
                        console.error(xhr.responseText);
                    }
                });
            }
        });
    }
</script>