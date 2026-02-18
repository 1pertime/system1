<?php
$number = $_POST["number"] ?? 50; // total tickets
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Queue Monitor</title>
<style>
body {
    margin: 0;
    background: #1a1a1a;
    color: #fff;
    font-family: 'Courier New', Courier, monospace;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100vh;
}

#currentTicket {
    font-size: 120px;
    font-weight: bold;
    background: #ff4d4d;
    padding: 50px 100px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 0 30px #ff4d4d;
    margin-bottom: 50px;
}

#upcomingTickets {
    display: flex;
    gap: 30px;
}

.upcoming {
    font-size: 60px;
    background: #333;
    padding: 20px 40px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 0 15px #000;
}
</style>
</head>
<body>

<!-- Current Ticket -->
<div id="currentTicket">Loading...</div>

<!-- Upcoming Tickets -->
<div id="upcomingTickets"></div>

<script>
// AJAX function to get current ticket
function fetchTickets() {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_current_ticket.php', true); // see next step
    xhr.onload = function() {
        if (this.status === 200) {
            const data = JSON.parse(this.responseText);
            document.getElementById('currentTicket').textContent = data.current;
            
            const upcomingDiv = document.getElementById('upcomingTickets');
            upcomingDiv.innerHTML = '';
            data.upcoming.forEach(ticket => {
                const div = document.createElement('div');
                div.className = 'upcoming';
                div.textContent = ticket;
                upcomingDiv.appendChild(div);
            });
        }
    }
    xhr.send();
}

// Fetch tickets every 3 seconds
fetchTickets();
setInterval(fetchTickets, 3000);
</script>

</body>
</html>
