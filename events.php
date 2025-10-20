<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Manage Events</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
   /* General Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background: linear-gradient(135deg, #f5f7ff, #ffffff);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.header {
    background: linear-gradient(135deg, #4a6cf7, #667eea);
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    flex-wrap: wrap;
    gap: 10px;
}

.header h1 {
    font-size: 28px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.logout-btn {
    background: white;
    color: #4a6cf7;
    border: none;
    padding: 12px 25px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s;
}

.logout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(74, 108, 247, 0.3);
}

.dashboard {
    display: flex;
    flex: 1;
}

.sidebar {
    width: 250px;
    background: white;
    border-right: 1px solid #e9ecef;
    padding: 30px 20px;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
}

.sidebar ul {
    list-style: none;
}

.sidebar li {
    margin-bottom: 15px;
}

.sidebar a {
    text-decoration: none;
    color: #495057;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 15px;
    border-radius: 10px;
    transition: all 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #4a6cf7;
    color: white;
    box-shadow: 0 5px 15px rgba(74, 108, 247, 0.2);
}

.main-content {
    flex: 1;
    padding: 40px;
    background: white;
}

h2 {
    margin-bottom: 30px;
    color: #4a6cf7;
    font-size: 32px;
    position: relative;
}

h2::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 50px;
    height: 3px;
    background: #4a6cf7;
}

/* Form & Button Styles */
button,
.btn {
    background-color: #4a6cf7;
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    transition: background 0.3s;
}

button:hover,
.btn:hover {
    background-color: #3955d1;
}

.copy-btn {
    background: #007bff;
    padding: 5px 10px;
}

.copy-btn:hover {
    background: #0056b3;
}

button.deactivate-btn {
    background-color: #dc3545;
}

button.deactivate-btn:hover {
    background-color: #c82333;
}

#create-event-form {
    background: #f8f9ff;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 40px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    display: grid;
    gap: 15px;
}

#create-event-form input,
#create-event-form select {
    padding: 12px;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s;
}

#create-event-form input:focus,
#create-event-form select:focus {
    outline: none;
    border-color: #4a6cf7;
    box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.1);
}

#create-event-form .submit-btn {
    background: #4a6cf7;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.3s;
}

#create-event-form .submit-btn:hover {
    background: #3955d1;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(74, 108, 247, 0.2);
}

/* Table Styles - Fixed */
.table-container {
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
}

th,
td {
    padding: 15px;
    text-align: center;
    vertical-align: middle;
    border-bottom: 1px solid #e9ecef;
}

th {
    background: #f8f9ff;
    font-weight: 600;
    color: #495057;
    white-space: nowrap;
}

tbody tr:hover {
    background: #f1f4ff;
}

tbody tr:last-child td {
    border-bottom: none;
}

/* Responsive Layouts */
@media (max-width: 768px) {
    .dashboard {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        padding: 20px;
        border-right: none;
        border-bottom: 1px solid #e9ecef;
    }

    .sidebar ul {
        display: flex;
        overflow-x: auto;
        gap: 10px;
        padding-bottom: 10px;
    }

    .sidebar li {
        margin-bottom: 0;
        flex-shrink: 0;
    }

    .main-content {
        padding: 20px;
    }

    .header h1 {
        font-size: 24px;
    }

    #create-event-form {
        grid-template-columns: 1fr;
    }

    table.responsive-table {
        display: block;
        width: 100%;
    }

    table.responsive-table thead {
        display: none;
    }

    table.responsive-table tr {
        display: block;
        margin-bottom: 15px;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        overflow: hidden;
    }

    table.responsive-table td {
        display: block;
        text-align: right;
        border-bottom: 1px solid #e9ecef;
        padding: 12px;
        position: relative;
    }

    table.responsive-table td:last-child {
        border-bottom: none;
    }

    table.responsive-table td::before {
        content: attr(data-label);
        font-weight: bold;
        color: #4a6cf7;
        float: left;
    }

    .table-container {
        padding: 10px;
        background: none;
        box-shadow: none;
    }
}
</style>
</head>
<body>
    <header class="header">
        <h1><i class="fas fa-dashboard"></i> Admin Dashboard</h1>
        <button class="logout-btn" onclick="window.location.href='logout.php';">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </header>
    
    <div class="dashboard">
        <nav class="sidebar">
            <ul>
                <li><a href="admin_dashboard.php"><i class="fas fa-users"></i> Manage Users</a></li>
                <li><a href="events.php" class="active"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
                <li><a href="analytics.html"><i class="fas fa-chart-bar"></i> View Analytics</a></li>
                <li><a href="profile.php" class="active"><i class="fas fa-user-edit"></i> Edit Profile</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h2>Manage Events</h2>

            <form id="create-event-form">
                <input type="text" id="event-name" placeholder="Event Name" required>
                <input type="date" id="start-date" placeholder="Start Date" required>
                <input type="date" id="end-date"   placeholder="End Date" required>
                <select id="event-section" required>
                    <option value="">Section</option>
                    <option value="up">UP</option>
                    <option value="hs">HS</option>
                    <option value="hss">HSS</option>
                </select>
                <input type="number" id="class-from" placeholder="Class From" required>
                <input type="number" id="class-to" placeholder="Class To" required>
                <button type="submit" class="submit-btn">Create Event</button>
            </form>

            <div class="table-container">
                <table class="responsive-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Unique Code</th>
                            <th>Date</th>
                            <th>Section</th>
                            <th>Classes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </main>
    </div>

<script>
document.getElementById('create-event-form').addEventListener('submit', async e => {
    e.preventDefault();
    
    // Disable form while submitting
    const form = e.target;
    const submitBtn = form.querySelector('.submit-btn');
    const originalBtnText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
    
    const fd = new FormData();
    fd.append('name', document.getElementById('event-name').value);
    fd.append('start_date', document.getElementById('start-date').value);
    fd.append('end_date', document.getElementById('end-date').value);
    fd.append('section', document.getElementById('event-section').value);
    fd.append('class_from', document.getElementById('class-from').value);
    fd.append('class_to', document.getElementById('class-to').value);
    
    try {
        const res = await fetch('create_event.php', { method: 'POST', body: fd });
        const data = await res.json();
        
        if (data.status === 'success') {
            // Show success message
            const successMsg = document.createElement('div');
            successMsg.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: #28a745;
                color: white;
                padding: 15px 25px;
                border-radius: 5px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 1000;
                animation: slideIn 0.5s ease;
            `;
            successMsg.innerHTML = `
                <i class="fas fa-check-circle"></i> 
                Event created successfully!<br>
                Code: <strong>${data.unique_code}</strong>
            `;
            document.body.appendChild(successMsg);
            
            // Remove the message after 5 seconds
            setTimeout(() => {
                successMsg.style.animation = 'slideOut 0.5s ease';
                setTimeout(() => successMsg.remove(), 500);
            }, 5000);
            
            // Reset form
            form.reset();
            
            // Reload events with animation
            const tbody = document.querySelector('tbody');
            tbody.style.opacity = '0.5';
            await loadEvents();
            tbody.style.opacity = '1';
            tbody.style.transition = 'opacity 0.3s ease';
            
        } else {
            // Show error message
            const errorMsg = document.createElement('div');
            errorMsg.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: #dc3545;
                color: white;
                padding: 15px 25px;
                border-radius: 5px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 1000;
                animation: slideIn 0.5s ease;
            `;
            errorMsg.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${data.message}`;
            document.body.appendChild(errorMsg);
            
            setTimeout(() => {
                errorMsg.style.animation = 'slideOut 0.5s ease';
                setTimeout(() => errorMsg.remove(), 500);
            }, 5000);
        }
    } catch (err) {
        console.error('Error creating event:', err);
        alert('An error occurred while creating the event. Please try again.');
    } finally {
        // Re-enable form
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    }
});

async function loadEvents(){
  const res=await fetch('list_events.php');
  const data=await res.json();
  const tb = document.querySelector('tbody'); 
  tb.innerHTML = '';
  if(data.status === 'success'){
    data.events.forEach(ev => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td data-label="Name">${ev.name}</td>
        <td data-label="Unique Code"><strong>${ev.unique_code}</strong> <button onclick="copyCode('${ev.unique_code}')" class="copy-btn"><i class="fas fa-copy"></i></button></td>
        <td data-label="Date">${ev.start_date} &rarr; ${ev.end_date}</td>
        <td data-label="Section">${ev.section}</td>
        <td data-label="Classes">${ev.class_from}-${ev.class_to}</td>
        <td data-label="Actions"><button onclick="openExams(${ev.id})">Manage Exams</button></td>
      `;
      tb.appendChild(tr);
    });
  }
}

function copyCode(code){
  navigator.clipboard.writeText(code).then(()=>{
    alert('Code copied to clipboard: ' + code);
  }).catch(err => {
    console.error('Failed to copy code: ', err);
    alert('Failed to copy code.');
  });
}

function openExams(eventId){
  window.location=`exams.php?event_id=${eventId}`;
}

loadEvents();
</script>

</body>
</html>