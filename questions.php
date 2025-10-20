<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Manage Questions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a6cf7;
            --secondary-color: #667eea;
            --background-color: #f5f7ff;
            --card-background: #ffffff;
            --text-color: #495057;
            --border-color: #e9ecef;
            --shadow-light: rgba(0, 0, 0, 0.05);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: var(--background-color); min-height: 100vh; display: flex; flex-direction: column; }
        .header { background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .logout-btn { background: white; color: var(--primary-color); border: none; padding: 12px 25px; border-radius: 30px; cursor: pointer; font-weight: 600; }
        .dashboard { display: flex; flex: 1; }
        .sidebar { width: 250px; background: var(--card-background); border-right: 1px solid var(--border-color); padding: 30px 20px; }
        .sidebar ul { list-style: none; } .sidebar li { margin-bottom: 15px; }
        .sidebar a { text-decoration: none; color: var(--text-color); display: flex; align-items: center; gap: 10px; padding: 12px 15px; border-radius: 10px; transition: all 0.3s; }
        .sidebar a.active, .sidebar a:hover { background: var(--primary-color); color: white; }
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        h2 { margin-bottom: 30px; color: var(--primary-color); font-size: 2rem; border-bottom: 3px solid var(--primary-color); padding-bottom: 10px; display: inline-block; }
        #create-question-form { background: #f8f9ff; padding: 25px; border-radius: 10px; margin-bottom: 40px; box-shadow: 0 5px 20px var(--shadow-light); display: grid; gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        label { font-weight: 600; color: var(--text-color); }
        input, select, textarea { padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 1rem; width: 100%; }
        .hidden { display: none; }
        .btn-submit { background: var(--primary-color); color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; font-weight: 600; width: auto; margin-top: 10px; justify-self: start; }
        .btn-submit:disabled { background-color: #a0aec0; cursor: not-allowed; }
        
        /* Styles for Option Groups with Images */
        .option-group { display: grid; grid-template-columns: 1fr auto; gap: 15px; align-items: center; border: 1px solid var(--border-color); padding: 15px; border-radius: 8px; background-color: var(--card-background); }
        .option-inputs { display: flex; flex-direction: column; gap: 10px; }
        .option-preview { width: 80px; height: 80px; border: 1px dashed #ccc; border-radius: 5px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; overflow: hidden; }
        .option-preview img { max-width: 100%; max-height: 100%; display: none; }
        .option-preview .placeholder { font-size: 12px; color: #6c757d; text-align: center; }

        /* Styles for Question Cards */
        .question-card { background: #f8f9ff; padding: 20px; border-radius: 10px; margin-bottom: 15px; box-shadow: 0 2px 10px var(--shadow-light); }
        .question-card-header { display: flex; justify-content: space-between; align-items: start; }
        .question-card-actions button { font-size: 12px; padding: 6px 10px; margin-left: 5px; cursor: pointer; border: none; border-radius: 5px; color: white; }
        .btn-edit { background-color: #ffc107; }
        .btn-delete { background-color: #dc3545; }
        .question-card p { font-weight: 600; color: var(--primary-color); margin-bottom: 10px; }
        .question-card ol { list-style: none; padding-left: 0; }
        .question-card li { margin-bottom: 5px; display: flex; align-items: center; gap: 10px; color: var(--text-color); font-weight: normal; }
        .question-card img { height: 40px; width: 40px; border-radius: 4px; object-fit: cover; }
    </style>
</head>
<body>
    <header class="header">
        <h1><i class="fas fa-question-circle"></i> Manage Questions</h1>
        <button class="logout-btn" onclick="window.location.href='logout.php';"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </header>
    
    <div class="dashboard">
        <nav class="sidebar">
               <ul>
                <li><a href="admin_dashboard.php"><i class="fas fa-users"></i> Manage Users</a></li>
                <li><a href="events.php" class="active"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
                <li><a href="analytics.html"><i class="fas fa-chart-bar"></i> View Analytics</a></li>
                <li><a href="profile.php" ><i class="fas fa-user-edit"></i> Edit Profile</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h2 id="form-title">Create New Question</h2>
            <form id="create-question-form" enctype="multipart/form-data">
                <input type="hidden" id="exam-id" name="exam_id">
                <input type="hidden" id="question-id" name="question_id">
              
                <div class="form-group">
                    <label for="q-type">Question Type:</label>
                    <select id="q-type" name="q_type" required>
                        <option value="mcq">MCQ (Text or Image Options)</option>
                        <option value="truefalse">True/False</option>
                        <option value="audio">Audio Question</option>
                        <option value="video">Video Question</option>
                        <option value="image">Image Question</option>
                    </select>
                </div>
              
                <div class="form-group">
                    <label for="question-text">Question Text:</label>
                    <textarea id="question-text" name="question_text" required rows="3"></textarea>
                </div>

                <div class="form-group hidden" id="main-media-group">
                    <label for="media-file">Main Media File (for Audio/Video/Image questions):</label>
                    <input type="file" id="media-file" name="media_file" accept="image/*, audio/*, video/*">
                </div>
                
                <div id="options-block">
                    </div>

                <div id="truefalse-block" class="hidden">
                    <div class="form-group">
                        <label for="truefalse-option">Correct Answer:</label>
                        <select id="truefalse-option" name="correct_option_tf">
                            <option value="1">True</option>
                            <option value="0">False</option>
                        </select>
                    </div>
                </div>
              
                <button type="submit" id="submit-question-btn" class="btn-submit">Add Question</button>
            </form>

            <div id="questions-list">
                </div>
        </main>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- ELEMENT SELECTORS ---
    const form = document.getElementById('create-question-form');
    const examIdInput = document.getElementById('exam-id');
    const questionIdInput = document.getElementById('question-id');
    const qTypeSelect = document.getElementById('q-type');
    const optionsBlock = document.getElementById('options-block');
    const truefalseBlock = document.getElementById('truefalse-block');
    const mainMediaGroup = document.getElementById('main-media-group');
    const questionsListDiv = document.getElementById('questions-list');
    const submitButton = document.getElementById('submit-question-btn');
    const formTitle = document.getElementById('form-title');
    
    // --- INITIAL SETUP ---
    const params = new URLSearchParams(location.search);
    examIdInput.value = params.get('exam_id') || '';
    if(!examIdInput.value) {
        alert("No Exam ID provided. Please return to the events page.");
        return;
    }

    // --- EVENT LISTENERS ---
    qTypeSelect.addEventListener('change', handleQuestionTypeChange);
    form.addEventListener('submit', handleFormSubmit);

    // --- UI & FORM LOGIC ---
    function handleQuestionTypeChange() {
        const type = qTypeSelect.value;
        const isMcq = ['mcq', 'audio', 'video', 'image'].includes(type);
        const isMedia = ['audio', 'video', 'image'].includes(type);
        
        optionsBlock.classList.toggle('hidden', !isMcq);
        truefalseBlock.classList.toggle('hidden', type !== 'truefalse');
        mainMediaGroup.classList.toggle('hidden', !isMedia);
    }

    function generateOptionsHTML() {
        let html = '<h4>Options</h4>';
        for (let i = 1; i <= 4; i++) {
            html += `
                <div class="option-group">
                    <div class="option-inputs">
                        <input type="text" name="options_text[]" class="option-text-input" placeholder="Option ${i} Text" required>
                        <input type="file" name="options_images[]" class="option-image-input" accept="image/*" data-preview="opt${i}-preview">
                        <input type="hidden" name="existing_options_images[]" id="existing-opt-img-${i}">
                    </div>
                    <div class="option-preview" id="opt${i}-preview">
                        <span class="placeholder">Image</span><img src="#" alt="Option Preview">
                    </div>
                </div>`;
        }
        html += `<div class="form-group">
                    <label for="correct-option">Correct Option:</label>
                    <select id="correct-option" name="correct_option">
                        <option value="1">Option 1</option><option value="2">Option 2</option><option value="3">Option 3</option><option value="4">Option 4</option>
                    </select>
                </div>`;
        optionsBlock.innerHTML = html;
        document.querySelectorAll('.option-image-input').forEach(input => input.addEventListener('change', handleImagePreview));
    }

    function handleImagePreview(event) {
        const input = event.target;
        const file = input.files[0];
        if (file) {
            const preview = document.getElementById(input.dataset.preview);
            const img = preview.querySelector('img');
            const placeholder = preview.querySelector('.placeholder');
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                img.style.display = 'block';
                placeholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    }
    
    function resetForm() {
        form.reset();
        questionIdInput.value = '';
        submitButton.textContent = 'Add Question';
        formTitle.textContent = 'Create New Question';
        document.querySelectorAll('.option-preview img').forEach(img => { img.style.display = 'none'; img.src = '#'; });
        document.querySelectorAll('.option-preview .placeholder').forEach(p => p.style.display = 'block');
        handleQuestionTypeChange();
    }

    // --- DATA HANDLING & API CALLS ---
    async function handleFormSubmit(e) {
        e.preventDefault();
        submitButton.disabled = true;
        submitButton.textContent = 'Saving...';

        const formData = new FormData(form);
        const endpoint = formData.get('question_id') ? 'update_question.php' : 'create_question.php';

        try {
            const res = await fetch(endpoint, { method: 'POST', body: formData });
            const data = await res.json();
            
            if (data.status === 'success') {
                alert(data.message || "Question saved!");
                resetForm();
                loadQuestions();
            } else {
                throw new Error(data.message || 'An unknown error occurred.');
            }
        } catch (error) {
            alert(`Error: ${error.message}`);
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = questionIdInput.value ? 'Update Question' : 'Add Question';
        }
    }

    async function loadQuestions() {
        const res = await fetch(`list_questions.php?exam_id=${examIdInput.value}`);
        const data = await res.json();
        let html = '<h3>Added Questions</h3>';
        if (data.status === 'success' && data.questions.length > 0) {
            data.questions.forEach(q => {
                let optionsHtml = '';
                if (['mcq', 'audio', 'video', 'image'].includes(q.q_type) && q.options) {
                    optionsHtml = `<ol>${q.options.map(opt => `<li>${opt.option_image_url ? `<img src="${opt.option_image_url}">` : ''}<span>${opt.option_text}</span>${q.correct_option == opt.option_index ? ' ✔️' : ''}</li>`).join('')}</ol>`;
                } else if (q.q_type === 'truefalse') {
                    optionsHtml = `<p><strong>Answer:</strong> ${q.correct_option == 1 ? 'True' : 'False'}</p>`;
                }
                html += `<div class="question-card">
                            <div class="question-card-header">
                                <p><strong>Q:</strong> ${q.question_text}</p>
                                <div class="question-card-actions">
                                    <button class="btn-edit" data-id="${q.id}">Edit</button>
                                    <button class="btn-delete" data-id="${q.id}">Delete</button>
                                </div>
                            </div>
                            ${q.media_url ? `<p><a href="${q.media_url}" target="_blank">View Media</a></p>` : ''}
                            ${optionsHtml}
                         </div>`;
            });
        } else {
            html += '<p>No questions added yet.</p>';
        }
        questionsListDiv.innerHTML = html;
        questionsListDiv.querySelectorAll('.btn-edit').forEach(b => b.addEventListener('click', () => loadQuestionForEdit(b.dataset.id)));
        questionsListDiv.querySelectorAll('.btn-delete').forEach(b => b.addEventListener('click', () => handleDeleteQuestion(b.dataset.id)));
    }

   async function loadQuestionForEdit(id) {
    const response = await fetch(`get_question_details.php?question_id=${id}`);
    const data = await response.json();
    if (data.status === 'success') {
        const q = data.question;
        resetForm();
        
        formTitle.textContent = 'Edit Question';
        submitButton.textContent = 'Update Question';
        questionIdInput.value = q.id;
        qTypeSelect.value = q.q_type;
        document.getElementById('question-text').value = q.question_text;
        
        handleQuestionTypeChange();
        
        if (['mcq', 'audio', 'video', 'image'].includes(q.q_type)) {
            
            // --- CHANGE IS HERE ---
            // Select all option text inputs at once
            const allOptionTextInputs = document.querySelectorAll('.option-text-input');

            q.options.forEach((opt, i) => {
                // Use the index 'i' to target the correct input from the list
                if (allOptionTextInputs[i]) {
                    allOptionTextInputs[i].value = opt.option_text;
                }

                // The rest of your image logic remains the same
                document.getElementById(`existing-opt-img-${i+1}`).value = opt.option_image_url || '';
                if(opt.option_image_url) {
                     const previewContainer = document.getElementById(`opt${i+1}-preview`);
                     previewContainer.querySelector('img').src = opt.option_image_url;
                     previewContainer.querySelector('img').style.display = 'block';
                     previewContainer.querySelector('.placeholder').style.display = 'none';
                }
            });
            document.getElementById('correct-option').value = q.correct_option;

        } else if (q.q_type === 'truefalse') {
            document.getElementById('truefalse-option').value = q.correct_option;
        }

        window.scrollTo(0, 0); // Scroll to top to see the form
    }
}

    async function handleDeleteQuestion(id) {
        if (confirm('Are you sure you want to delete this question?')) {
            const fd = new FormData();
            fd.append('question_id', id);
            const res = await fetch('delete_question.php', { method: 'POST', body: fd });
            const data = await res.json();
            alert(data.message);
            if(data.status === 'success') loadQuestions();
        }
    }

    // --- INITIAL PAGE LOAD ---
    generateOptionsHTML();
    handleQuestionTypeChange();
    loadQuestions();
});
</script>
</body>
</html>