<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}
$exam_id = intval($_GET['exam_id'] ?? 0);
if ($exam_id <= 0) {
    header("Location: user_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewFolder5</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* (Your existing CSS styles) */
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
            align-items: center;
        }
        
        .header {
            background: linear-gradient(135deg, #4a6cf7, #667eea);
            color: white;
            padding: 1.5rem;
            width: 100%;
            text-align: center;
            box-shadow: 0 0.25rem 1.25rem rgba(0, 0, 0, 0.1);
        }
        
        .exam-container {
            width: 90%;
            max-width: 800px;
            margin: 2rem auto;
            background: white;
            padding: 1.5rem;
            border-radius: 0.625rem;
            box-shadow: 0 0.3125rem 1.25rem rgba(0,0,0,0.05);
        }
        
        .question-box {
            border: 1px solid #e9ecef;
            padding: 1.25rem;
            border-radius: 0.625rem;
            margin-bottom: 1.25rem;
        }
        
        .question-text {
            font-size: clamp(1rem, 2.5vw, 1.25rem);
            margin-bottom: 1rem;
            color: #495057;
        }

        .media-container {
            margin-bottom: 1rem;
            text-align: center;
            width: 100%;
        }
        
        .media-container img, 
        .media-container video {
            width: 100%;
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
        }

        /* --- CSS FIX STARTS HERE --- */
        .audio-player {
            width: 100%;
            display: block; /* Ensures the element is visible */
            margin-top: 10px;
        }
        /* --- CSS FIX ENDS HERE --- */

        .media-container iframe {
            width: 100%;
            aspect-ratio: 16/9;
            border-radius: 0.5rem;
        }
        
        .options-list {
            list-style: none;
            padding: 0;
        }
        
        .options-list li {
            margin-bottom: 0.625rem;
            font-size: clamp(0.9rem, 2vw, 1rem);
        }
        
        .options-list input[type="radio"] {
            margin-right: 0.625rem;
            transform: scale(1.2);
        }

        .timer {
            font-size: clamp(1rem, 2vw, 1.1rem);
            font-weight: bold;
            color: #dc3545;
            text-align: right;
            margin-bottom: 1rem;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: space-between;
        }

        .action-buttons button {
            flex: 1;
            padding: 0.75rem 1.25rem;
            border: none;
            border-radius: 0.3125rem;
            cursor: pointer;
            color: white;
            font-weight: bold;
            font-size: clamp(0.9rem, 2vw, 1rem);
            min-width: 120px;
        }
.options-list img {
    display: block;
    margin-top: 5px;
    max-width: 200px;
    height: auto;
    border: 1px solid #ddd;
    border-radius: 6px;
}

        
        #next-btn {
            background: #4a6cf7;
        }

        #submit-btn {
            background: #28a745;
        }
        .options-list {
    list-style: none;
    padding: 0;
}

.options-list li {
    margin-bottom: 10px;
}

.option-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    transition: 0.2s ease;
}

.option-label:hover {
    background: #f1f5ff;
    border-color: #4a6cf7;
}

.option-label input[type="radio"] {
    transform: scale(1.2);
    margin-right: 10px;
    accent-color: #4a6cf7; /* Modern browsers */
}

.option-img {
    max-width: 180px;
    max-height: 120px;
    border-radius: 6px;
    border: 1px solid #ddd;
    transition: transform 0.2s ease;
}

.option-label:hover .option-img {
    transform: scale(1.05);
}
#submission-screen {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    overflow: hidden;
    color: white;
    flex-direction: column;
    text-align: center;
    animation: fadeIn 1s ease;
}

/* Optional: particle-like moving background using simple CSS */
#submission-screen::before {
    content: "";
    position: absolute;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.2) 1%, transparent 1%) repeat;
    background-size: 50px 50px;
    animation: moveBG 20s linear infinite;
    z-index: 0;
    top: -50%;
    left: -50%;
}

@keyframes moveBG {
    from { transform: translate(0,0); }
    to { transform: translate(50%,50%); }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.submission-content {
    position: relative;
    z-index: 1;
}

.submission-img {
    max-width: 200px;
    margin-bottom: 20px;
}
#celebration-screen {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    z-index: 9999;
    overflow: hidden;
    color: white;
    font-size: 2rem;
    animation: gradientBG 15s ease infinite;
    background-size: 400% 400%;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.celebration-text {
    z-index: 1;
    text-align: center;
    background: rgba(255, 255, 255, 0.1);
    padding: 2rem;
    border-radius: 20px;
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    animation: scaleIn 0.5s ease-out;
}

.celebration-text h1 {
    font-size: 3.5rem;
    margin-bottom: 1rem;
    text-shadow: 0 0 10px rgba(255,255,255,0.5);
    animation: rainbow 5s linear infinite;
}

.celebration-text h2 {
    font-size: 2.5rem;
    margin: 1rem 0;
    animation: pulse 2s infinite;
}

@keyframes rainbow {
    0% { color: #ff0000; }
    20% { color: #ffd700; }
    40% { color: #00ff00; }
    60% { color: #00ffff; }
    80% { color: #ff00ff; }
    100% { color: #ff0000; }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

@keyframes scaleIn {
    0% { transform: scale(0); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}

/* Confetti pieces */
.confetti {
    position: absolute;
    width: 15px;
    height: 15px;
    opacity: 0.9;
    z-index: 0;
    pointer-events: none;
    animation: confettiFall linear forwards;
    box-shadow: 0 0 10px rgba(255,255,255,0.3);
}

.confetti.square {
    clip-path: polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%);
}

.confetti.triangle {
    clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
}

.confetti.circle {
    border-radius: 50%;
}

.confetti.star {
    clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
}

.confetti.heart {
    clip-path: path('M12 4.248c-3.148-5.402-12-3.825-12 2.944 0 4.661 5.571 9.427 12 15.808 6.43-6.381 12-11.147 12-15.808 0-6.792-8.875-8.306-12-2.944z');
}

@keyframes confettiFall {
    0% {
        transform: translateY(-100vh) rotate(0deg) scale(0);
        opacity: 1;
    }
    50% {
        transform: translateY(50vh) rotate(360deg) scale(1.2);
        opacity: 0.8;
    }
    100% {
        transform: translateY(100vh) rotate(720deg) scale(0.8);
        opacity: 0;
    }
}

/* Sparkles */
.sparkle {
    position: absolute;
    width: 6px;
    height: 6px;
    background-color: white;
    border-radius: 50%;
    animation: sparkle 1.5s linear infinite;
    box-shadow: 0 0 20px 2px rgba(255,255,255,0.8);
}

@keyframes sparkle {
    0% { transform: scale(0) rotate(0deg); opacity: 0; }
    50% { transform: scale(2) rotate(180deg); opacity: 1; }
    100% { transform: scale(0) rotate(360deg); opacity: 0; }
}

/* Firework Effect */
.firework {
    position: absolute;
    width: 4px;
    height: 4px;
    border-radius: 50%;
    animation: firework 1s ease-out forwards;
    box-shadow: 0 0 10px 2px gold;
}

@keyframes firework {
    0% {
        transform: translate(0, 0) scale(1);
        opacity: 1;
        box-shadow: 0 0 20px 2px gold;
    }
    100% {
        transform: translate(var(--dx), var(--dy)) scale(0);
        opacity: 0;
        box-shadow: 0 0 40px 6px gold;
    }
}

/* Pop Effect */
.pop {
    position: absolute;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: radial-gradient(circle, white, gold);
    animation: pop 0.5s ease-out forwards;
    box-shadow: 0 0 30px 10px rgba(255,215,0,0.8);
}

@keyframes pop {
    0% { transform: scale(0); opacity: 1; }
    50% { transform: scale(15); opacity: 0.5; }
    100% { transform: scale(30); opacity: 0; }
}


    </style>
</head>
<body>
    <header class="header">
        <h1>KCSL</h1>
    </header>
    
    <div class="exam-container">
        <div id="question-area">
            </div>
        <div class="action-buttons">
            <button id="next-btn" style="display:none;">Next Question</button>
            <button id="submit-btn" style="display:none;">Submit Exam</button>
        </div>
    </div>
    <script>
        // --- JAVASCRIPT LOGIC ---
        // (This section is unchanged, but included for completeness)
        const examId = <?php echo $exam_id; ?>;
        const questionArea = document.getElementById('question-area');
        const nextBtn = document.getElementById('next-btn');
        const submitBtn = document.getElementById('submit-btn');
        
        let questions = [];
        let currentQuestionIndex = 0;
        let userAnswers = {};
        let timer;
        const TIME_PER_QUESTION = 30;

        async function fetchQuestions() {
            try {
                const res = await fetch(`list_user_questions.php?exam_id=${examId}`); 
                const data = await res.json();
                if (data.status === 'success' && data.questions.length > 0) {
                    questions = data.questions;
                    displayQuestion();
                } else {
                    questionArea.innerHTML = '<p>No questions found for this exam.</p>';
                }
            } catch (err) {
                console.error('Error fetching questions:', err);
                questionArea.innerHTML = '<p>Failed to load questions. Please try again.</p>';
            }
        }

        function getYouTubeEmbedUrl(url) {
            const regex = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i;
            const match = url.match(regex);
            return match ? `https://www.youtube.com/embed/${match[1]}?enablejsapi=1` : null;
        }

        function displayQuestion() {
            if (currentQuestionIndex >= questions.length) {
                questionArea.innerHTML = '<p>You have reached the end of the exam. Click Submit to finish.</p>';
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'block';
                clearTimeout(timer);
                return;
            }

            const q = questions[currentQuestionIndex];
            
            let mediaHtml = '';
            
            if (q.media_url) {
                if (q.q_type === 'audio') {
                    // --- HTML FIX ---
                    // Added class="audio-player" to the audio tag
                    mediaHtml = `<div class="media-container">
                                    <p>The timer will start after the audio finishes.</p>
                                    <audio src="${q.media_url}" controls id="media-player" preload="auto" class="audio-player"
                                           onerror="console.error('Audio load failed. Check path: ${q.media_url}'); alert('Audio failed to load. Check console.');">
                                        Your browser does not support the audio element.
                                    </audio>
                                </div>`;
                } else if (q.q_type === 'video') {
                    const youtubeEmbedUrl = getYouTubeEmbedUrl(q.media_url);
                    if (youtubeEmbedUrl) {
                        mediaHtml = `<div class="media-container">
                                        <p>The timer will start after the video finishes.</p>
                                        <iframe id="media-player" src="${youtubeEmbedUrl}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    </div>`;
                    } else {
                        mediaHtml = `<div class="media-container">
                                        <p>The timer will start after the video finishes.</p>
                                        <video src="${q.media_url}" controls id="media-player" width="100%" preload="auto">Your browser does not support the video tag.</video>
                                    </div>`;
                    }
                } else if (q.q_type === 'image') {
                    mediaHtml = `<div class="media-container">
                                    <img src="${q.media_url}" alt="Question Image">
                                </div>`;
                }
            }
            
            let optionsHtml = '';
            if (q.q_type === 'truefalse') {
                optionsHtml = `<ul class="options-list">
                                    <li><input type="radio" name="option" value="1" id="opt1"> <label for="opt1">True</label></li>
                                    <li><input type="radio" name="option" value="0" id="opt2"> <label for="opt2">False</label></li>
                                  </ul>`;
            } else if (['mcq', 'audio', 'video', 'image'].includes(q.q_type)) {
                optionsHtml = `<ul class="options-list">
    ${q.options.map((opt, i) => {
        let optionContent = '';

        // Case: text + image
        if (opt.option_text && opt.option_image_url) {
            optionContent = `
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                    <span>${opt.option_text}</span>
                    <img src="${opt.option_image_url}" alt="Option Image" class="option-img">
                </div>`;
        } 
        // Case: only image
        else if (opt.option_image_url) {
            optionContent = `<img src="${opt.option_image_url}" alt="Option Image" class="option-img">`;
        } 
        // Case: only text
        else {
            optionContent = `<span>${opt.option_text}</span>`;
        }

        return `
            <li>
                <label class="option-label">
                    <input type="radio" name="option" value="${opt.option_index}" id="opt${i + 1}">
                    ${optionContent}
                </label>
            </li>`;
    }).join('')}
</ul>`;


            }

            questionArea.innerHTML = `
                <div class="timer" id="timer-display"></div>
                <div class="question-box">
                    <p class="question-text">Q${currentQuestionIndex + 1}: ${q.question_text}</p>
                    ${mediaHtml}
                    <form id="question-form">
                        ${optionsHtml}
                    </form>
                </div>
            `;
            
            // (The rest of the JS logic remains unchanged...)
            const isMediaTimed = ['audio', 'video'].includes(q.q_type) && !getYouTubeEmbedUrl(q.media_url);
            const isYouTubeVideo = q.q_type === 'video' && getYouTubeEmbedUrl(q.media_url);

            if (isMediaTimed || isYouTubeVideo) {
                nextBtn.style.display = 'none';

                if(isYouTubeVideo){
                     if(window.YT && window.YT.Player){
                         new YT.Player('media-player', {
                             events: {
                                 'onStateChange': (event) => {
                                     if (event.data === YT.PlayerState.ENDED) {
                                         startTimer(TIME_PER_QUESTION);
                                         nextBtn.style.display = 'block';
                                     }
                                 }
                             }
                         });
                       } else {
                           window.onYouTubeIframeAPIReady = () => {
                               new YT.Player('media-player', {
                                   events: {
                                       'onStateChange': (event) => {
                                           if (event.data === YT.PlayerState.ENDED) {
                                               startTimer(TIME_PER_QUESTION);
                                               nextBtn.style.display = 'block';
                                           }
                                       }
                                   }
                               });
                           };
                           const tag = document.createElement('script');
                           tag.src = "https://www.youtube.com/iframe_api";
                           const firstScriptTag = document.getElementsByTagName('script')[0];
                           firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
                       }
                } else {
                    const mediaPlayer = document.getElementById('media-player');
                    if(mediaPlayer) {
                        mediaPlayer.addEventListener('ended', () => {
                            startTimer(TIME_PER_QUESTION);
                            nextBtn.style.display = 'block';
                        }, { once: true });
                    }
                }
            } else {
                startTimer(TIME_PER_QUESTION);
                nextBtn.style.display = 'block';
            }
        }
        
        function startTimer(duration) {
            let timeLeft = duration;
            const timerDisplay = document.getElementById('timer-display');
            if(!timerDisplay) return;

            timerDisplay.textContent = `Time left: ${timeLeft}s`;
            
            clearInterval(timer);
            timer = setInterval(() => {
                timeLeft--;
                timerDisplay.textContent = `Time left: ${timeLeft}s`;
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    moveToNextQuestion();
                }
            }, 1000);
        }
        
        function saveAnswer() {
            const form = document.getElementById('question-form');
            if (form) {
                const selected = form.querySelector('input[name="option"]:checked');
                if (selected) {
                    userAnswers[questions[currentQuestionIndex].id] = selected.value;
                }
            }
        }

        function moveToNextQuestion() {
            clearInterval(timer);
            saveAnswer();
            currentQuestionIndex++;
            displayQuestion();
        }

        nextBtn.addEventListener('click', moveToNextQuestion);
        submitBtn.addEventListener('click', submitExam);

        async function submitExam() {
    saveAnswer();
    
    const fd = new FormData();
    fd.append('exam_id', examId);
    fd.append('answers', JSON.stringify(userAnswers));
    
    try {
        const res = await fetch('submit_exam.php', { method: 'POST', body: fd });
        const data = await res.json();
        
        if (data.status === 'success') {
            // Create celebration screen
            const celebrationScreen = document.createElement('div');
            celebrationScreen.id = 'celebration-screen';
            
            // Calculate percentage score for dynamic message
            const percentage = Math.round((data.score / questions.length) * 100);
            let emoji = '🎉';
            let message = 'Good job!';
            
            if (percentage >= 90) {
                emoji = '🌟';
                message = 'Outstanding!';
            } else if (percentage >= 80) {
                emoji = '🏆';
                message = 'Excellent!';
            } else if (percentage >= 70) {
                emoji = '🎯';
                message = 'Well done!';
            }
            
            // Add celebration content with enhanced formatting
            celebrationScreen.innerHTML = `
                <div class="celebration-text">
                    <h1>${emoji} ${message} ${emoji}</h1>
                    <h2>Score: ${data.score}/${questions.length}</h2>
                    <h2 style="color: #ffd700;">${percentage}%</h2>
                    <p style="font-size: 1.2rem; margin-top: 20px;">
                        Redirecting to dashboard in 5 seconds...
                    </p>
                </div>
            `;
            
            document.body.appendChild(celebrationScreen);
            
            // Create initial burst of confetti
            for (let i = 0; i < 150; i++) {
                createConfetti();
            }
            
            // Continue creating confetti at intervals
            const confettiInterval = setInterval(() => {
                for (let i = 0; i < 15; i++) {
                    createConfetti();
                }
            }, 300);
            
            // Create sparkles
            createSparkles();
            
            // Create fireworks at random positions
            const fireworksInterval = setInterval(() => {
                const x = Math.random() * window.innerWidth;
                const y = Math.random() * (window.innerHeight / 2);
                createFirework(x, y);
            }, 400);
            
            // Add click event for interactive fireworks
            celebrationScreen.addEventListener('click', (e) => {
                createFirework(e.clientX, e.clientY);
            });
            
            // Redirect after 5 seconds and cleanup
            setTimeout(() => {
                clearInterval(confettiInterval);
                clearInterval(fireworksInterval);
                window.location.href = 'user_dashboard.php';
            }, 5000);
        } else {
            alert('Error submitting exam: ' + data.message);
        }
    } catch (err) {
        console.error('Error submitting exam:', err);
        alert('A network or server error occurred.');
    }
}

function createConfetti() {
    const confetti = document.createElement('div');
    confetti.className = 'confetti';
    
    // Enhanced confetti properties
    const colors = [
        '#ff0000', '#00ff00', '#0000ff', '#ffff00', '#ff00ff', '#00ffff',
        '#ffd700', '#ff69b4', '#7fffd4', '#9400d3', '#00fa9a',
        '#FFD700', '#FFA500', '#FF1493', '#00FF7F', '#4169E1'
    ];
    const shapes = ['square', 'triangle', 'circle', 'star', 'heart'];
    const glitterColors = ['gold', 'silver', 'white', '#FFD700'];
    
    const size = Math.random() * 20 + 8;
    const left = Math.random() * 100;
    const duration = Math.random() * 4 + 2;
    const delay = Math.random() * 3;
    
    confetti.classList.add(shapes[Math.floor(Math.random() * shapes.length)]);
    
    // Add metallic/glitter effect randomly
    if (Math.random() > 0.7) {
        confetti.style.background = `linear-gradient(135deg, ${
            glitterColors[Math.floor(Math.random() * glitterColors.length)]
        }, ${
            colors[Math.floor(Math.random() * colors.length)]
        })`;
        confetti.style.filter = 'brightness(1.5) contrast(1.2)';
    } else {
        confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
    }
    
    confetti.style.width = size + 'px';
    confetti.style.height = size + 'px';
    confetti.style.left = left + 'vw';
    confetti.style.animationDuration = duration + 's';
    confetti.style.animationDelay = delay + 's';
    
    document.getElementById('celebration-screen').appendChild(confetti);
    
    setTimeout(() => {
        confetti.remove();
    }, (duration + delay) * 1000);
}

function createSparkles() {
    const createSparkle = () => {
        const sparkle = document.createElement('div');
        sparkle.className = 'sparkle';
        
        const left = Math.random() * 100;
        const top = Math.random() * 100;
        
        sparkle.style.left = left + 'vw';
        sparkle.style.top = top + 'vh';
        
        // Random sparkle colors
        const colors = ['#FFD700', '#FFF', '#FFA500', '#FF69B4'];
        sparkle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
        
        document.getElementById('celebration-screen').appendChild(sparkle);
        
        setTimeout(() => {
            sparkle.remove();
        }, 1500);
    };
    
    // Create sparkles more frequently
    setInterval(createSparkle, 100);
}

function createFirework(x, y) {
    const particles = 30;
    const container = document.getElementById('celebration-screen');
    
    for (let i = 0; i < particles; i++) {
        const particle = document.createElement('div');
        particle.className = 'firework';
        
        const angle = (i * 360) / particles;
        const velocity = 100 + Math.random() * 50;
        
        particle.style.left = x + 'px';
        particle.style.top = y + 'px';
        particle.style.setProperty('--dx', Math.cos(angle * Math.PI / 180) * velocity + 'px');
        particle.style.setProperty('--dy', Math.sin(angle * Math.PI / 180) * velocity + 'px');
        
        container.appendChild(particle);
        
        setTimeout(() => particle.remove(), 1000);
    }
    
    // Add pop effect
    const pop = document.createElement('div');
    pop.className = 'pop';
    pop.style.left = x + 'px';
    pop.style.top = y + 'px';
    container.appendChild(pop);
    setTimeout(() => pop.remove(), 500);
}

        fetchQuestions();

    </script>
</body>
</html>