<!DOCTYPE html>
<html>
<head>
  <title>Blood Bank Chatbot</title>
  <style>
    html, body {
      height: 100%;
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      display: flex;
      flex-direction: column;
    }

    h2 {
      text-align: center;
      margin: 10px 0;
      color: #c1121f;
    }

    /* Main container */
    #chat-container {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 10px;
    }

    #chatbox {
      flex: 1;
      width: 100%;
      max-width: 600px;   /* Wider on laptop */
      border: 1px solid #ccc;
      overflow-y: auto;
      padding: 10px;
      background: linear-gradient(to bottom right, #ffe5e5, #ffffff);
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      display: flex;
      flex-direction: column;
    }

    .bubble {
      max-width: 80%;
      padding: 8px 12px;
      margin: 5px 0;
      border-radius: 12px;
      font-size: 14px;
      line-height: 1.4;
      word-wrap: break-word;
    }
    .user {
      background: rgba(255,255,255,0.9);
      align-self: flex-end;
    }
    .bot {
      background: rgba(193,18,31,0.9);
      color: white;
      align-self: flex-start;
    }

    #inputArea {
      display: flex;
      gap: 5px;
      width: 100%;
      max-width: 600px;
      margin-top: 10px;
    }
    #userInput { 
      flex: 1;
      padding: 10px; 
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    button {
      padding: 10px 15px;
      border: none;
      border-radius: 6px;
      background: #c1121f;
      color: white;
      font-weight: bold;
      cursor: pointer;
    }
    button:hover {
      background: #a50f19;
    }

    /* Mobile optimization */
    @media (max-width: 600px) {
      #chatbox, #inputArea {
        max-width: 100%;
      }
    }
  </style>
</head>
<body>
  <h2>💬 BloodBot - FAQ Assistant</h2>
  <div id="chat-container">
    <div id="chatbox"></div>
    <div id="inputArea">
      <input type="text" id="userInput" placeholder="Ask a question..." onkeydown="if(event.key==='Enter') sendMessage()" />
      <button onclick="sendMessage()">Send</button>
    </div>
  </div>

<script>
function addMessage(text, sender) {
  const box = document.getElementById("chatbox");
  const msg = document.createElement("div");
  msg.classList.add("bubble", sender);
  msg.innerHTML = text;
  box.appendChild(msg);
  box.scrollTop = box.scrollHeight;
}

function sendMessage() {
  let inputField = document.getElementById("userInput");
  let input = inputField.value.trim();
  if (!input) return;

  // Show user message
  addMessage(input, "user");

  let reply = getBotReply(input);

  // Bot reply after short delay for realism
  setTimeout(() => addMessage(reply, "bot"), 400);

  inputField.value = "";
}

function getBotReply(userText) {
  const q = userText.toLowerCase();

  if (q.includes("eligible") || q.includes("eligibility"))
    return "You're eligible if you are 18–60 years old and weigh more than 50kg.";
  else if (q.includes("donate") && q.includes("how"))
    return "Go to the 'Book Appointment' section from your dashboard.";
  else if (q.includes("certificate"))
    return "You can download your certificate after a successful donation.";
  else if (q.includes("blood group"))
    return "Your blood group is usually stored in your profile.";
  else if (q.includes("appointment"))
    return "Appointments can be booked from the dashboard under 'Book Appointment'.";
  else if (q.includes("location") || q.includes("address"))
    return "Our main blood bank is located at Tara Hospital, Near Bus Stand, Islampur.";
  else if (q.includes("contact") || q.includes("phone") || q.includes("email"))
    return "You can contact us at help@bloodbank.org or call +91-9876543210.";
  else if (q.includes("working hours") || q.includes("open") || q.includes("timing"))
    return "We are open from 9:00 AM to 6:00 PM, Monday to Saturday.";
  else if (q.includes("report") || q.includes("test result"))
    return "Lab reports can be collected from the reception or downloaded from your profile.";
  else if (q.includes("types of donation") || q.includes("donation types"))
    return "We accept Whole Blood, Platelet (Apheresis), and Plasma donations.";
  else if (q.includes("minimum gap") || q.includes("next donation"))
    return "You should wait at least 3 months before donating blood again.";
  else if (q.includes("benefits"))
    return "Blood donation helps save lives, improves your health, and promotes blood cell regeneration.";
  else
    return "Sorry, I didn't understand. You can ask about eligibility, appointment, location, timings, or contact info.";
}
</script>
</body>
</html>