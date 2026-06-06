function doPost(e) {
    var name = e.parameter.name;
    var email = e.parameter.email;
    var phone = e.parameter.phone;
    var text = e.parameter.text;

    // Process the data as needed, for example, save it to a Google Sheet
    var sheet = SpreadsheetApp.openById('1k7w1BVCTtQ4_Xcybq_vAp39AWaffgX4Bo78vM-i1HEw').getActiveSheet();
    sheet.appendRow([name, email, phone, text]);

    // Return a response
    return ContentService.createTextOutput("Data received successfully");
}

function validation() {
    var username = $('input[name=name]').val();
    var emailid = $('input[name=email]').val();
    var phnno = $('input[name=phone]').val();
    var text = $('input[name=text]').val();

    console.log("Username:", username); // Debugging log
    console.log("Email:", emailid);     // Debugging log
    console.log("Phone:", phnno);       // Debugging log
    console.log("Text:", text);         // Debugging log

    if (!username) {
        showErrorModal('Please Enter The Name');
        $('input[name=name]').focus();
        return false;
    } else if (!emailid) {
        showErrorModal('Please Enter Email-id');
        $('input[name=email]').focus();
        return false;
    } else if (!phnno) {
        showErrorModal('Please Enter The Mobile Number');
        $('input[name=phone]').focus();
        return false;
    } else if (phnno.length < 9 || phnno.length > 10) {
        showErrorModal('Please Enter A Valid Mobile Number');
        $('input[name=phone]').focus();
        return false;
    } else if (!text) {
        showErrorModal('Please Enter Your Concern');
        $('input[name=text]').focus();
        return false;
    }
    return true; // All validations passed
}

// Function to show error modal
function showErrorModal(message) {
    $('#errorMessage').text(message);
    $('#errorModal').modal('show');
}



function handleFormSubmit(event) {
    event.preventDefault(); // Prevent the default form submission

    // Call validation function
    if (!validation()) {
        return; // If validation fails, do not proceed with AJAX
    }

    // Serialize the form data
    var formData = $(event.target).serialize();

    // Send the data to the Google Apps Script using AJAX
    $.ajax({
        url: 'https://script.google.com/macros/s/AKfycbwz0xftbER0ibS3kl7jbYvbll-zsys-RWsDBIWszdVMHJYrPtYJJwhJeC2GK1zkvNsZ/exec', // Replace with your Google Apps Script URL
        type: 'POST',
        data: formData,
        success: function(response) {
            // Check if the response indicates success
            if (response === "Data received successfully") {
                $('#successModal').modal('show');
                document.getElementById("contactForm").reset(); // Reset the form
            } else {
                showErrorModal('Unexpected response from server.');
            }
        },
        error: function(error) {
            console.error('Error:', error);
            showErrorModal('There was an error submitting the form. Please try again.');
        }
    });
}





        function toggleOtherInput() {
            var optionsDropdown = document.getElementById("options");
            var otherInput = document.getElementById("otherInput");
            var customInput = document.getElementById("coption");

            if (optionsDropdown.value === "Others") {
                otherInput.style.display = "block";
                coption.required = true; // Make the input required if "Other" is selected
            } else {
                otherInput.style.display = "none";
                coption.required = false; // Remove the required attribute if "Other" is not selected
            }
        }




        


        