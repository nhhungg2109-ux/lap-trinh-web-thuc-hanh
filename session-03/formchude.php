<?php
// session-03/formchude.php
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Chọn chủ đề &amp; cấu hình</title>
  <style>
    :root {
      --bg: #f4f6fb;
      --card: #ffffff;
      --text: #0f172a;
      --muted: #64748b;
      --border: #e2e8f0;
      --navy: #0f294a;
      --primary: #2563eb;
      --primary-soft: #eff6ff;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      padding: 28px 16px;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
    }

    .container {
      max-width: 920px;
      margin: 0 auto;
    }

    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 24px;
      box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }

    h2 {
      margin: 0 0 6px;
      font-size: 22px;
    }

    .subtitle {
      margin: 0 0 18px;
      color: var(--muted);
      font-size: 14px;
    }

    .topics-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
      gap: 12px;
      margin-bottom: 20px;
    }

    .topic-card {
      border: 1.5px solid var(--border);
      border-radius: 12px;
      padding: 14px;
      background: #fff;
      cursor: pointer;
      transition: 0.15s ease;
    }

    .topic-card:hover {
      border-color: var(--primary);
    }

    .topic-card.active {
      border-color: var(--primary);
      background: var(--primary-soft);
    }

    .topic-count {
      margin-top: 6px;
      font-size: 13px;
      color: var(--muted);
    }

    .cfg-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 14px;
      margin-bottom: 22px;
    }

    .field label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 6px;
    }

    .field select {
      width: 100%;
      padding: 10px 12px;
      border-radius: 10px;
      border: 1px solid var(--border);
      background: #fff;
      font-size: 14px;
    }

    .actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .btn {
      padding: 10px 16px;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      border: 1px solid transparent;
    }

    .btn-ghost {
      background: #fff;
      color: var(--text);
      border-color: var(--border);
    }

    .btn-navy {
      background: var(--navy);
      color: #fff;
    }

    @media (max-width: 640px) {
      .cfg-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="container">
    <div id="view-topics"></div>
  </div>

  <script>
    class TopicForm {
      constructor(app) {
        this.app = app;
        this.topics = [
          "Lập trình Web",
          "Cơ sở dữ liệu",
          "Mạng máy tính",
          "Cấu trúc dữ liệu"
        ];
        this.el = document.getElementById("view-topics");
      }

      render() {
        const cfg = this.app.config;
        const questions = Array.isArray(this.app.questions) ? this.app.questions : [];

        this.el.innerHTML = `
          <div class="card">
            <h2>Chọn chủ đề &amp; cấu hình</h2>
            <p class="subtitle">Chọn chủ đề rồi bấm Bắt đầu làm bài.</p>

            <div class="topics-grid">
              ${this.topics.map((t) => {
                const cnt = questions.filter((q) => q.topic === t).length;
                const activeClass = cfg.topic === t ? "active" : "";
                return `
                  <div class="topic-card ${activeClass}" data-t="${t}">
                    <strong>${t}</strong>
                    <div class="topic-count">${cnt} câu</div>
                  </div>
                `;
              }).join("")}
            </div>

            <div class="cfg-grid">
              <div class="field">
                <label for="cCount">Số câu</label>
                <select id="cCount">
                  <option value="3" ${cfg.count === 3 ? "selected" : ""}>3 câu</option>
                  <option value="5" ${cfg.count === 5 ? "selected" : ""}>5 câu</option>
                  <option value="10" ${cfg.count === 10 ? "selected" : ""}>10 câu</option>
                </select>
              </div>

              <div class="field">
                <label for="cDur">Thời gian</label>
                <select id="cDur">
                  <option value="5" ${cfg.duration === 5 ? "selected" : ""}>5 phút</option>
                  <option value="10" ${cfg.duration === 10 ? "selected" : ""}>10 phút</option>
                  <option value="15" ${cfg.duration === 15 ? "selected" : ""}>15 phút</option>
                </select>
              </div>

              <div class="field">
                <label for="cLvl">Mức độ</label>
                <select id="cLvl">
                  <option value="Dễ" ${cfg.level === "Dễ" ? "selected" : ""}>Dễ</option>
                  <option value="Trung bình" ${cfg.level === "Trung bình" ? "selected" : ""}>Trung bình</option>
                  <option value="Khó" ${cfg.level === "Khó" ? "selected" : ""}>Khó</option>
                </select>
              </div>
            </div>

            <div class="actions">
              <button type="button" class="btn btn-ghost" id="toCrud">Quản lý câu hỏi</button>
              <button type="button" class="btn btn-navy" id="startBtn">Bắt đầu làm bài &rarr;</button>
            </div>
          </div>
        `;

        this.el.querySelectorAll(".topic-card").forEach((c) => {
          c.onclick = () => {
            cfg.topic = c.dataset.t;
            this.render();
          };
        });

        this.el.querySelector("#cCount").onchange = (e) => {
          cfg.count = Number(e.target.value);
        };

        this.el.querySelector("#cDur").onchange = (e) => {
          cfg.duration = Number(e.target.value);
        };

        this.el.querySelector("#cLvl").onchange = (e) => {
          cfg.level = e.target.value;
        };

        this.el.querySelector("#toCrud").onclick = () => {
          this.app.go("crud");
        };

        this.el.querySelector("#startBtn").onclick = () => {
          cfg.count = Number(this.el.querySelector("#cCount").value);
          cfg.duration = Number(this.el.querySelector("#cDur").value);
          cfg.level =