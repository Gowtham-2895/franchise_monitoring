// jsPDF report builder for Monthly Report page
async function generatePDF(){
  if(typeof reportData==='undefined'){ alert('No report data'); return; }
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF('p','mm','a4');
  const o = reportData.outlet, hs = reportData.score || {};

  doc.setFontSize(20); doc.text('Franchise Monthly Report', 20, 25);
  doc.setFontSize(12); doc.text(`Outlet: ${o.name}`, 20, 38);
  doc.text(`Location: ${o.city}, ${o.state}`, 20, 46);
  doc.text(`Period: ${reportData.month}`, 20, 54);
  doc.text(`Generated: ${reportData.generated}`, 20, 62);

  doc.setFontSize(14); doc.text('Performance Summary', 20, 80);
  doc.setFontSize(11);
  const score = Number(hs.composite_score||0).toFixed(1);
  doc.text(`Composite Health Score: ${score}/100`, 20, 90);
  doc.text(`Month-to-Date Sales: Rs. ${Number(reportData.mtd).toLocaleString('en-IN')}`, 20, 98);
  doc.text(`Complaints This Month: ${reportData.complaints.length}`, 20, 106);
  doc.text(`Compliance Items: ${reportData.compliance.length}`, 20, 114);

  doc.addPage();
  doc.setFontSize(14); doc.text('Compliance Status', 20, 20);
  doc.setFontSize(10); let y=32;
  doc.text('Item', 20, y); doc.text('Category', 80, y); doc.text('Expiry', 130, y); doc.text('Status', 170, y);
  y+=4; doc.line(20,y,190,y); y+=6;
  reportData.compliance.forEach(c=>{
    if(y>270){ doc.addPage(); y=20; }
    doc.text(String(c.item_name||''), 20, y);
    doc.text(String(c.category||''), 80, y);
    doc.text(String(c.expiry_date||''), 130, y);
    doc.text(String(c.status||''), 170, y);
    y+=7;
  });

  doc.addPage();
  doc.setFontSize(14); doc.text('Complaints This Month', 20, 20);
  doc.setFontSize(10); y=32;
  doc.text('Date', 20, y); doc.text('Category', 60, y); doc.text('Status', 110, y); doc.text('Description', 140, y);
  y+=4; doc.line(20,y,190,y); y+=6;
  reportData.complaints.forEach(c=>{
    if(y>270){ doc.addPage(); y=20; }
    doc.text(String(c.complaint_date||''), 20, y);
    doc.text(String(c.category||''), 60, y);
    doc.text(String(c.status||''), 110, y);
    doc.text(String(c.description||'').substring(0,30), 140, y);
    y+=7;
  });

  doc.save(`Report-${o.name.replace(/\s+/g,'_')}-${reportData.month.replace(' ','_')}.pdf`);
}
