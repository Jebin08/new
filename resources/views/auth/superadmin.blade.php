<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <div class="login">
        <h3 class="text-center mb-3">Super Admin</h3>
        <form id="form-submit" action="">
            @csrf
            <p id="msg"></p>
            <input type="email" name="email" id="email" class="form-control mb-3">
            <div id="email_error" class="error"></div>
            <input type="password" name="password" id="password" class="form-control mb-3">
            <div id="password_error" class="error"></div>
            <button type="submit">Login</button>
            

        </form>
    </div>

    
    <script>
        function showError(){
            $("#msg").html("");
            $(".error").html("");
        }
        $("#form-submit").submit(function(e){
            e.preventDefault();
            showError();
            var form = $(this);
            var formData = form.serialize();
            var formError = false;

            form.find("input[name]").each(function(){
                var field = $(this).attr("name");
                var value = $(this).val();
                if(value == ""){
                    $("#" + field + "_error").html(field + "is Required");
                var formError = true;

                }
                

            })
            if (formError) {
                return;
            }


            /* ajax submit */
            $.ajax({
                 url: "{{ route('superlogin.post') }}",
                 type: "POST",
                 data: formData,

                 success: function(response){
                    if(response.status == "success") {
                        $("#msg").html("<div class='alert alert-success mb-3'>" + response.message + "</div>");
                        setTimeout(function(){
                            window.Location.href = response.redirect;
                        }, 1000)
                    }

                    else{
                        $("#msg").html("<div class='alert alert-danger mb-3'>" + response.message + "</div>");

                    }
                    

                 },

                error : function(xhr){
                    if(xhr.status == "422"){
                        var errors = xhr.responseJson.errors;
                        $.each(errors, function(field, message){
                            $("#" + field + "_error").html(message[0])
                        
                        })
                    }
                }



            });

        })
    </script>
</body>
</html>