class TopicForm {
  constructor(app) {
    this.app = app;
    this.topics = ["Lập trình Web", "Cơ sở dữ liệu", "Mạng máy tính", "Cấu trúc dữ liệu"];
    this.el = document.getElementById("view-topics");
  }

  render() {
    const cfg = this.app.config;
    this.el.innerHTML = `
      <div class="card">
        <h2 style="margin:0 0 4px;">Chọn chủ đề &amp; cấu hình</h2>
        <p style="margin:0;color:var(--muted);font-size:14px;">Chọn chủ đề rồi bấm Bắt đầu làm bài.</p>
        <div class="topics-grid">
          ${this.topics.map(t => {
            const cnt = this.app.questions.filter(q => q.topic === t).length;
            return `<div class="topic-card ${cfg.topic === t ? "active" : ""}" data-t="${t}"><strong>${t}</strong><div style="color:var(--muted);font-size:13px;margin-top:6px;">${cnt} câu</div></div>`;
          }).join("")}
        </div>
        <div class="cfg-grid">
          <div class="field" style="margin:0;"><label>Số câu</label><select id="cCount"><option value="3" ${cfg.count===3?"selected":""}>3 câu</option><option value="5" ${cfg.count===5?"selected":""}>5 câu</option></select></div>
          <div class="field" style="margin:0;"><label>Thời gian</label><select id="cDur"><option value="10" ${cfg.duration===10?"selected":""}>10 phút</option><option value="15" ${cfg.duration===15?"selected":""}>15 phút</option></select></div>
          <div class="field" style="margin:0;"><label>Mức độ</label><select id="cLvl"><option ${cfg.level==="Dễ"?"selected":""}>Dễ</option><option ${cfg.level==="Trung bình"?"selected":""}>Trung bình</option><option ${cfg.level==="Khó"?"selected":""}>Khó</option></select></div>
        </div>
        <div style="display:flex;justify-content:space-between;margin-top:20px;">
          <button type="button" class="btn btn-ghost" id="toCrud">Quản lý câu hỏi</button>
          <button type="button" class="btn btn-navy" id="startBtn">Bắt đầu làm bài →</button>
        </div>
      </div>`;
    this.el.querySelectorAll(".topic-card").forEach(c => c.onclick = () => { cfg.topic = c.dataset.t; this.render(); });
    this.el.querySelector("#toCrud").onclick = () => this.app.go("crud");
    this.el.querySelector("#startBtn").onclick = () => {
      cfg.count = Number(this.el.querySelector("#cCount").value);
      cfg.duration = Number(this.el.querySelector("#cDur").value);
      cfg.level = this.el.querySelector("#cLvl").value;
      this.app.startQuiz();
    };
  }
}