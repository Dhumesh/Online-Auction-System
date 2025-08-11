
    //javascript part for the password confirmation
    function confirm_pass(password){
        var p = document.getElementById('pwd').value;
        var status = document.getElementById('status');

        if(password == ""){
            status.innerText = "";
        }

        else if(password == p){
            status.innerText = "✅";        
        }

        else{
            status.innerText = "❌";  
        }

    }

