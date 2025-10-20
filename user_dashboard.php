<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 0.25rem 1.25rem rgba(0, 0, 0, 0.1);
        }
        
        .header h1 {
            font-size: clamp(1.5rem, 4vw, 1.75rem);
            text-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.2);
        }
        
        .logout-btn {
            background: white;
            color: #4a6cf7;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 1.875rem;
            cursor: pointer;
            font-weight: 600;
            font-size: clamp(0.9rem, 2vw, 1rem);
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.3125rem 0.9375rem rgba(74,108,247,0.3);
        }
        
        .main-content {
            flex: 1;
            padding: 2rem 5%;
            background: white;
        }
        
        h2 {
            margin-bottom: 1.5rem;
            color: #4a6cf7;
            font-size: clamp(1.5rem, 3.5vw, 2rem);
            position: relative;
        }
        
        h2::after {
            content: '';
            position: absolute;
            bottom: -0.625rem;
            left: 0;
            width: 3.125rem;
            height: 0.1875rem;
            background: #4a6cf7;
        }
        
        #join-event-form {
            background: #f8f9ff;
            padding: 1.25rem;
            border-radius: 0.625rem;
            margin-bottom: 2rem;
            box-shadow: 0 0.3125rem 1.25rem rgba(0,0,0,0.05);
            display: flex;
            flex-direction: row;
            gap: 0.9375rem;
            align-items: center;
        }

        #join-event-form input {
            flex-grow: 1;
            padding: 0.75rem;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            font-size: clamp(0.9rem, 2vw, 1rem);
        }

        #join-event-form button {
            background: #28a745;
            color: white;
            border: none;
            padding: 0.75rem 1.25rem;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            font-size: clamp(0.9rem, 2vw, 1rem);
            transition: all 0.3s;
            min-width: 100px;
        }

        #join-event-form button:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 0.625rem;
            margin-bottom: 1.875rem;
        }
        
        th, td {
            padding: 0.9375rem;
            text-align: left;
            background: white;
            box-shadow: 0 0.125rem 0.625rem rgba(0,0,0,0.05);
            font-size: clamp(0.85rem, 2vw, 0.95rem);
        }
        
        th {
            background: #f8f9ff;
            font-weight: 600;
            color: #495057;
        }
        
        td {
            border-top: 1px solid #e9ecef;
            border-bottom: 1px solid #e9ecef;
        }
        
        td:first-child {
            border-left: 1px solid #e9ecef;
            border-radius: 0.625rem 0 0 0.625rem;
        }
        
        td:last-child {
            border-right: 1px solid #e9ecef;
            border-radius: 0 0.625rem 0.625rem 0;
        }

        .exam-btn {
            background: #4a6cf7;
            color: white;
            border: none;
            padding: 0.625rem 1rem;
            border-radius: 0.3125rem;
            cursor: pointer;
            font-size: clamp(0.85rem, 2vw, 0.9rem);
            transition: all 0.3s;
            width: 100%;
            text-align: center;
        }
        .exam-btn:hover:not(:disabled) {
            background: #3955d1;
            transform: translateY(-2px);
        }

        .exam-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }

        /* Media Queries for Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                padding: 1.5rem 3%;
            }

            .header {
                padding: 0.75rem;
                flex-direction: column;
                gap: 0.5rem;
            }

            .header h1 {
                font-size: clamp(1.2rem, 3.5vw, 1.5rem);
            }

            .logout-btn {
                width: 100%;
                padding: 0.625rem;
            }

            #join-event-form {
                flex-direction: column;
                padding: 1rem;
            }

            #join-event-form input,
            #join-event-form button {
                width: 100%;
            }

            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            th, td {
                min-width: 120px;
            }
        }

        @media (max-width: 480px) {
            h2 {
                font-size: clamp(1.2rem, 3vw, 1.5rem);
            }

            th, td {
                font-size: clamp(0.75rem, 2.5vw, 0.85rem);
                padding: 0.625rem;
            }

            .exam-btn {
                font-size: clamp(0.75rem, 2.5vw, 0.85rem);
                padding: 0.5rem;
            }

            #join-event-form input,
            #join-event-form button {
                font-size: clamp(0.8rem, 2.5vw, 0.9rem);
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>KCSL</h1>
        <button class="logout-btn" onclick="window.location.href='logout.php';">Logout</button>
    </header>
    
    <main class="main-content">
        <h2>Join Event</h2>
        <form id="join-event-form">
            <input type="text" id="unique-code" placeholder="Enter 6-digit Event Code" required>
            <button type="submit">Join</button>
        </form>

        <h2>My Exams</h2>
        <table id="exams-table">
            <thead>
                <tr>
                    <th>Exam Title</th>
                    <th>Action</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </main>

    <script>
    document.getElementById('join-event-form').addEventListener('submit', async e => {
        e.preventDefault();
        const code = document.getElementById('unique-code').value.trim();
        if (code.length !== 6) {
            alert('Please enter a valid 6-digit code.');
            return;
        }

        const fd = new FormData();
        fd.append('code', code);

        try {
            const res = await fetch('join_event.php', { method: 'POST', body: fd });
            const data = await res.json();

            if (data.status === 'success') {
                alert('Successfully joined event!');
                document.getElementById('unique-code').value = '';
                loadExams();
            } else {
                alert('Error: ' + data.message);
            }
        } catch (err) {
            console.error('Failed to fetch from join_event.php:', err);
            alert('A network or server error occurred. Please check the browser console.');
        }
    });

    async function loadExams() {
        const tb = document.querySelector('#exams-table tbody');
        tb.innerHTML = '<tr><td colspan="5" style="text-align:center;">Loading exams...</td></tr>';
        
        try {
            const res = await fetch('list_user_exams.php');
            const data = await res.json();
            tb.innerHTML = '';

            if (data.status === 'success' && data.exams.length > 0) {
                data.exams.forEach(exam => {
                    const tr = document.createElement('tr');
                    let actionButton = '';
                    let scoreDisplay = 'N/A';
                    const now = new Date();
                    const examDateTime = new Date(`${exam.exam_date}T${exam.start_time}`);
                    const endDateTime = new Date(`${exam.exam_date}T${exam.end_time}`);

                    if (exam.score !== null) {
                        scoreDisplay = exam.score;
                        actionButton = '<button class="exam-btn" disabled>Submitted</button>';
                    } else if (now < examDateTime) {
                        actionButton = '<button class="exam-btn" disabled>Upcoming</button>';
                    } else if (now >= examDateTime && now <= endDateTime) {
                        actionButton = `<button class="exam-btn" onclick="startExam(${exam.id})">Start Exam</button>`;
                    } else {
                        actionButton = '<button class="exam-btn" disabled>Expired</button>';
                    }

                    tr.innerHTML = `
                        <td>${exam.title} (${exam.event_name})</td>
                        <td>${actionButton}</td>
                        <td>${exam.exam_date}</td>
                        <td>${exam.start_time.substring(0, 5)} - ${exam.end_time.substring(0, 5)}</td>
                        <td>${scoreDisplay}</td>
                    `;
                    tb.appendChild(tr);
                });
            } else {
                tb.innerHTML = '<tr><td colspan="5" style="text-align:center;">No exams found. Join an event with a code.</td></tr>';
            }
        } catch (err) {
            console.error('Failed to load exams:', err);
            tb.innerHTML = '<tr><td colspan="5" style="text-align:center; color:red;">Error loading exams. Please try again.</td></tr>';
        }
    }

    function startExam(examId) {
        window.location.href = `take_exam.php?exam_id=${examId}`;
    }

    loadExams();
    </script>
</body>
</html>