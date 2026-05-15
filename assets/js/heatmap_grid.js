// 7×24 peak-hour heatmap grid renderer
function renderPeakGrid(containerId, rows){
  const grid = Array.from({length:7},()=>Array(24).fill(0));
  let max=0;
  rows.forEach(r=>{ const d=(+r.dow)-1, h=+r.h, t=+r.total; grid[d][h]=t; if(t>max) max=t; });
  const days=['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
  const hours=Array.from({length:24},(_,i)=>i);
  let html='<div class="table-responsive"><table class="peak-grid"><thead><tr><th></th>';
  hours.forEach(h=>html+=`<th>${h}</th>`);
  html+='</tr></thead><tbody>';
  for(let d=0;d<7;d++){
    html+=`<tr><th>${days[d]}</th>`;
    for(let h=0;h<24;h++){
      const v=grid[d][h]; const intensity=max?(v/max):0;
      const bg=`rgba(13,110,253,${intensity.toFixed(2)})`;
      const color=intensity>0.5?'#fff':'#222';
      html+=`<td style="background:${bg};color:${color}" title="${days[d]} ${h}:00 — ₹${Math.round(v).toLocaleString('en-IN')}">${v>0?Math.round(v/1000)+'k':''}</td>`;
    }
    html+='</tr>';
  }
  html+='</tbody></table></div>';
  document.getElementById(containerId).innerHTML=html;
}
