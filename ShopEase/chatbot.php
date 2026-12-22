<!DOCTYPE html>
<html>
<head>
    <title>ShopEase AI Assistant</title>
     <link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-5">

<div class="card mx-auto" style="max-width:550px">

<div class="card-header bg-primary text-white">
    ShopEase Assistant
</div>

<div class="card-body" id="chatBox"
style="height:300px; overflow-y:auto;">

<p class="alert alert-light border">
Bot: Hello! How can I help you?
</p>

</div>

<div class="card-footer">

<form id="chatForm" class="d-flex gap-2">

<input type="text"
id="message"
class="form-control"
placeholder="Type your message..."
required>

<button class="btn btn-primary">
Send
</button>

</form>

</div>
</div>

<script>

document.getElementById("chatForm")
.addEventListener("submit", function(event) {

    event.preventDefault();

    let input = document.getElementById("message");

    let message = input.value.trim();

    if (!message) return;

    let box = document.getElementById("chatBox");

    let user = document.createElement("p");

    user.className = "alert alert-primary text-end";

    user.textContent = "You: " + message;

    box.appendChild(user);

    let reply = "";

    let question = message.toLowerCase();

    if (question.includes("product")) {

        reply = "Visit our Products page to view products.";

    }

    else if (question.includes("order")) {

        reply = "You can place an order through Checkout.";

    }

    else if (question.includes("price")) {

        reply = "Product prices are available on the Products page.";

    }

    else if (question.includes("hello")) {

        reply = "Hello! Welcome to ShopEase.";

    }

    else {

        reply = "Please contact our store administrator for more help.";

    }

    let bot = document.createElement("p");

    bot.className = "alert alert-light border";

    bot.textContent = "Bot: " + reply;

    box.appendChild(bot);

    input.value = "";

    box.scrollTop = box.scrollHeight;

});

</script>

</body>
</html>