// Chart.js helpers — Franchise Monitor
window._charts = window._charts || {};
function destroyChart(id){ if(window._charts[id]){ window._charts[id].destroy(); delete window._charts[id]; } }

function drawGauge(id, score){
  destroyChart(id);
  const color = score>=70?'#198754':(score>=40?'#ffc107':'#dc3545');
  const ctx = document.getElementById(id).getContext('2d');
  window._charts[id] = new Chart(ctx,{
    type:'doughnut',
    data:{datasets:[{data:[score,100-score],backgroundColor:[color,'#e9ecef'],borderWidth:0}]},
    options:{circumference:180,rotation:270,cutout:'70%',plugins:{legend:{display:false},tooltip:{enabled:false}}}
  });
}

function drawDaily(id, rows){
  destroyChart(id);
  const ctx = document.getElementById(id).getContext('2d');
  window._charts[id] = new Chart(ctx,{
    type:'bar',
    data:{labels:rows.map(r=>r.sale_date),datasets:[{label:'Sales (₹)',data:rows.map(r=>+r.total),backgroundColor:'#4f46e5'}]},
    options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
  });
}

function drawDow(id, rows){
  destroyChart(id);
  const labels=['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
  const data=[0,0,0,0,0,0,0];
  rows.forEach(r=>data[r.d-1]=+r.total);
  const ctx=document.getElementById(id).getContext('2d');
  window._charts[id] = new Chart(ctx,{type:'pie',data:{labels,datasets:[{data,backgroundColor:['#4f46e5','#10b981','#f59e0b','#ef4444','#3b82f6','#8b5cf6','#ec4899']}]}});
}

function drawHours(id, rows){
  destroyChart(id);
  const ctx=document.getElementById(id).getContext('2d');
  window._charts[id]=new Chart(ctx,{
    type:'bar',
    data:{labels:rows.map(r=>r.h+':00'),datasets:[{label:'Avg Sales',data:rows.map(r=>+r.avg_amt),backgroundColor:'#10b981'}]},
    options:{plugins:{legend:{display:false}}}
  });
}

function drawTargetActual(id, rows, target){
  destroyChart(id);
  const months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  const actual=Array(12).fill(0);
  rows.forEach(r=>actual[r.m-1]=+r.actual);
  const targets=Array(12).fill(target);
  const ctx=document.getElementById(id).getContext('2d');
  window._charts[id]=new Chart(ctx,{
    type:'line',
    data:{labels:months,datasets:[
      {label:'Actual',data:actual,borderColor:'#4f46e5',backgroundColor:'rgba(79,70,229,.1)',tension:.3,fill:true},
      {label:'Target',data:targets,borderColor:'#dc3545',borderDash:[5,5],fill:false}
    ]},
    options:{scales:{y:{beginAtZero:true}}}
  });
}
