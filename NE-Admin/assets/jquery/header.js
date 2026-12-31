function getUserHeaderData() {

    $.ajax({
        url: "Controllers/User.php?condition=userHeaderFetch",
        type: "GET",
        dataType: "json",

        success: function (response) {

            if (response.status === 1 && response.userHeaderFetch) {

                const user = response.userHeaderFetch;
                var fulllName = user.first_name + " " + user.last_name;
                var initials = fulllName.split(/\s+/).slice(0, 2).map(word => word.charAt(0).toUpperCase()).join('');
                // Populate header elements
                $(document).find(".headerUserName").text(user.first_name );
                $(document).find(".initials").text(initials);
                $(document).find(".headerUserEmail").text(user.email);
                $(document).find(".headerUserType").text(user.user_type);

            } else {

                console.error(response.message || "Unable to fetch user information.");
                toastr.error(response.message || "Unable to fetch user information.", "Error");

                // Redirect to login if authentication fails
                setTimeout(() => {
                    window.location.href = "logout.php";    
                }, 1000);
                
            }
        },

        error: function (xhr, status, error) {
            console.error("User header AJAX error:", error);
        }
    });
}
$(document).ready(function(){
    console.log("before function");
    
    getUserHeaderData();
    console.log("after function");
})