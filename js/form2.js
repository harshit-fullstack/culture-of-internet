document.getElementById("form2").addEventListener("submit", function (e) {
  e.preventDefault(); // Form submit roko

  // Input values correctly access karo via ID
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const phone = document.getElementById("phone").value.trim();

  // Agar koi field empty hai toh alert karo
  if (!name || !email || !phone) {
    alert("Please fill all the fields.");
    return;
  }

  // WhatsApp number (apna number daalna, with country code)
  const whatsappNumber = "918130840080";

  // Properly formatted message with line breaks
  const message = `Hey! I would like to know more. Please find my details below:.%0AName: ${name}%0AEmail: ${email}%0APhone: ${phone}`;

  // WhatsApp open karo
  const url = `https://wa.me/${whatsappNumber}?text=${message}`;
  window.open(url, '_blank');
});


//  still have doubts

const forms = [
  { id: "form-demo", title: "Hi! I’d like to register for the demo class. Here are my details:" },
  { id: "form-counselling", title: "Hello! I need counselling for the course. Please connect with me:" },
  { id: "form-brochure", title: "Hey! I’m interested, kindly share the brochure. My details are below:" }

];

const whatsappNumber = "918130840080"; // <-- apna number daalo yaha

forms.forEach(formObj => {
  const form = document.getElementById(formObj.id);
  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const name = form.querySelector('input[name="name"]').value.trim();
    const email = form.querySelector('input[name="email"]').value.trim();
    const phone = form.querySelector('input[name="phone"]').value.trim();

    if (!name || !email || !phone) {
      alert("Please fill all the fields.");
      return;
    }

    const message = `${formObj.title}%0AName: ${name}%0AEmail: ${email}%0APhone: ${phone}`;
    const url = `https://wa.me/${whatsappNumber}?text=${message}`;
    window.open(url, '_blank');
  });
});


// contact form


function whatsapp() {
  const name = document.getElementById('user_name').value.trim();
  const email = document.getElementById('user_email').value.trim();
  const phone = document.getElementById('user_phone').value.trim();
  const course = document.getElementById('user_course').value;

  const modeOnline = document.getElementById('mode_online');
  const modeClassroom = document.getElementById('mode_classroom');
  let mode = '';

  if (modeOnline.checked) {
    mode = modeOnline.value;
  } else if (modeClassroom.checked) {
    mode = modeClassroom.value;
  }

  if (!name || !email || !phone || !mode || !course) {
    alert("Please fill in all required fields.");
    return;
  }

  const message = `Hello! I am interested in your course. Here are my details:
👤 Name: ${name}
📧 Email: ${email}
📱 Phone: ${phone}
🎓 Mode: ${mode}
📚 Course: ${course}`;

  const whatsappNumber = "918130840080"; // ← Replace with your number
  const whatsappURL = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

  window.open(whatsappURL, '_blank');
}

