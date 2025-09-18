// Year in footer (on landing)
document.getElementById('year') && (document.getElementById('year').textContent = new Date().getFullYear());

// IntersectionObserver for reveal (landing)
const revealers = document.querySelectorAll('.reveal-up');
if (revealers.length){
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(e.isIntersecting){
        e.target.classList.add('visible');
        io.unobserve(e.target);
      }
    });
  },{threshold:.15});
  revealers.forEach(el=>io.observe(el));
}

// Chatbot UI (shared)
const chatToggle = document.getElementById('chat-toggle');
const chatBox = document.getElementById('chatbox');
const chatClose = document.getElementById('chat-close');
const chatForm = document.getElementById('chat-form');
const chatInput = document.getElementById('chat-input');
const chatBody = document.getElementById('chat-body');

function appendMsg(text, who='bot'){
  const div = document.createElement('div');
  div.className = `chat-msg ${who}`;
  div.textContent = text;
  chatBody.appendChild(div);
  chatBody.scrollTop = chatBody.scrollHeight;
}
if (chatToggle) chatToggle.addEventListener('click', ()=> chatBox.classList.toggle('open'));
if (chatClose) chatClose.addEventListener('click', ()=> chatBox.classList.remove('open'));
if (chatForm) {
  chatForm.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const q = chatInput.value.trim();
    if(!q) return;
    appendMsg(q,'user');
    chatInput.value = '';
    appendMsg('Typing…');
    try{
      const res = await fetch('../server/chatbot.php', {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({message:q})
      });
      const data = await res.json();
      chatBody.lastChild.remove();
      appendMsg(data.reply || 'Sorry, I had trouble answering that.');
    }catch(err){
      chatBody.lastChild.remove();
      appendMsg('Network error. Please try again.');
    }
  });
}

// BMI Calculator
const bmiForm = document.getElementById('bmiForm');
if (bmiForm) {
  bmiForm.addEventListener('submit',(e)=>{
    e.preventDefault();
    const h = parseFloat(document.getElementById('height').value);
    const w = parseFloat(document.getElementById('weight').value);
    const bmi = +(w / ((h/100)**2)).toFixed(1);
    const result = document.getElementById('bmiResult');
    const bmiValue = document.getElementById('bmiValue');
    const bmiLabel = document.getElementById('bmiLabel');
    let label = 'Normal';
    if (bmi < 18.5) label = 'Underweight';
    else if (bmi >= 25 && bmi < 30) label = 'Overweight';
    else if (bmi >= 30) label = 'Obese';
    result.classList.remove('d-none');
    result.textContent = `Your BMI is ${bmi} (${label}).`;
    if (bmiValue) bmiValue.textContent = bmi;
    if (bmiLabel) bmiLabel.textContent = label;
  });
}

// Workout Logger (POST)
const workoutForm = document.getElementById('workoutForm');
if (workoutForm) {
  workoutForm.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const fd = new FormData(workoutForm);
    const payload = Object.fromEntries(fd.entries());
    try{
      const res = await fetch('../server/save_workout.php', {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      document.getElementById('workoutMsg').textContent = data.message || 'Saved.';
      const countEl = document.getElementById('workoutCount');
      countEl.textContent = String(Number(countEl.textContent||0)+1);
      workoutForm.reset();
      // refresh history
      loadWorkouts();
    }catch(err){
      document.getElementById('workoutMsg').textContent = 'Error saving workout.';
    }
  });
}

// ======= Dashboard Extras (Tasks / Water / Steps / History) =======
const tasksEl = document.getElementById('tasks');
if (tasksEl){
  const key = 'hf_tasks_' + new Date().toISOString().slice(0,10);
  const saved = JSON.parse(localStorage.getItem(key) || '{}');
  tasksEl.querySelectorAll('input[type=checkbox]').forEach(cb=>{
    const k = cb.dataset.k;
    cb.checked = !!saved[k];
    cb.addEventListener('change', ()=>{
      saved[k] = cb.checked;
      localStorage.setItem(key, JSON.stringify(saved));
    });
  });
  document.getElementById('resetTasks').addEventListener('click', ()=>{
    tasksEl.querySelectorAll('input[type=checkbox]').forEach(cb=> cb.checked=false);
    localStorage.setItem(key, '{}');
  });
}

// Water tracker
const waterNow = document.getElementById('waterNow');
if (waterNow){
  const k = 'hf_water_' + new Date().toISOString().slice(0,10);
  let n = +(localStorage.getItem(k) || 0);
  waterNow.textContent = n + ' / 8';
  // quick double-click on KPI to add a glass
  waterNow.parentElement.parentElement.parentElement.addEventListener('dblclick', ()=>{
    n = Math.min(8, n+1);
    localStorage.setItem(k, String(n));
    waterNow.textContent = n + ' / 8';
  });
}

// Steps demo
const stepsNow = document.getElementById('stepsNow');
if (stepsNow){
  const k = 'hf_steps_' + new Date().toISOString().slice(0,10);
  let s = +(localStorage.getItem(k) || 0);
  stepsNow.textContent = s;
  document.getElementById('addSteps').addEventListener('click', ()=>{
    const val = +(document.getElementById('stepsInput').value || 0);
    if (val > 0){
      s += val;
      localStorage.setItem(k, String(s));
      stepsNow.textContent = s;
      document.getElementById('stepsInput').value='';
    }
  });
}

// Workout history (GET) + Chart.js
let wkChart;
async function loadWorkouts(){
  const rows = document.getElementById('wkRows');
  if (!rows) return;
  rows.innerHTML = `<tr><td colspan="4" class="text-muted">Loading…</td></tr>`;
  try{
    const res = await fetch('../server/get_workouts.php');
    const data = await res.json(); // [{created_at,type,duration_min,calories}]
    if (!Array.isArray(data) || !data.length){
      rows.innerHTML = `<tr><td colspan="4" class="text-muted">No workouts yet.</td></tr>`;
      if (wkChart) wkChart.destroy();
      return;
    }
    rows.innerHTML = data.map(w=>(
      `<tr><td>${new Date(w.created_at).toLocaleString()}</td><td>${w.type}</td><td>${w.duration_min} min</td><td>${w.calories}</td></tr>`
    )).join('');

    // chart: durations by date
    const labels = data.map(w=> new Date(w.created_at).toLocaleDateString());
    const durations = data.map(w=> w.duration_min);
    const ctx = document.getElementById('wkChart').getContext('2d');
    if (wkChart) wkChart.destroy();
    wkChart = new Chart(ctx, {
      type:'line',
      data:{ labels, datasets:[{ label:'Duration (min)', data:durations }] },
      options:{ responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } }
    });

    // bump KPI count (this week simple calc)
    const since = Date.now() - 7*24*3600*1000;
    const weekly = data.filter(w=> new Date(w.created_at).getTime() >= since).length;
    const countEl = document.getElementById('workoutCount');
    if (countEl) countEl.textContent = weekly;
  }catch(e){
    rows.innerHTML = `<tr><td colspan="4" class="text-danger">Failed to load.</td></tr>`;
  }
}
document.getElementById('wkRows') && loadWorkouts();
