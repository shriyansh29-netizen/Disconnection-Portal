function showDiv(divId) {
            console.log("Hello from JS!");
            // Hide all divs
            if(divId === "AccountHistory")
            {
                console.log("Name is: OBSV " );
                let divs = document.querySelectorAll('.CreateUser');
                divs.forEach(div => div.style.display = 'none');
                divs = document.querySelectorAll('.table-section');
                divs.forEach(div => div.style.display = 'none');
                document.getElementById(divId).style.display = 'block';
                document.getElementById('MainForm').action = "/DP/AccountHistory.php";
            }
            if(divId === "CreateUser")
            {
                console.log("Name is: SHRIYANSH " );
                let divs = document.querySelectorAll('.AccountHistory');
                divs.forEach(div => div.style.display = 'none');
                document.getElementById(divId).style.display = 'block';
                document.getElementById('.table-section').style.display = 'block';
            }
            if(divId === "UploadActionableData")
            {
                document.getElementById('MainForm').action = "/DP/UploadActionableData.php";
            }

           
        }