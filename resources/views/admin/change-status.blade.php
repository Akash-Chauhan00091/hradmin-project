
<script>
    function changeStatus(id, table) {
       
        const tdid = id;

        $.ajax({
            url: '/admin/change-status',
            type: 'POST',
            data: {
                id: tdid,
                table: table,
                _token: '{{ csrf_token() }}',
            },
            success: function(response) {
                if (response.status === 300 || response.status === 404) {
                    swal({
                        text: response.message,
                        icon: "error", 
                        button: "Cancel",
                    });
                } else if (response.status === 200) {
                    swal({
                        text: response.message,
                        icon: "success",
                        button: "Ok",
                    });
                }

                console.log(response);
            },
            error: function(xhr, status, error) {
                alert("Error occurred while updating status.");
                console.error(xhr.responseText);
            }
        })

    }
</script>
