<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
// session-03/formchude.php
$topics = [
    ["name" => "Lập trình Web", "count" => 2],
    ["name" => "Cơ sở dữ liệu", "count" => 1],
    ["name" => "Mạng máy tính", "count" => 1],
    ["name" => "Cấu trúc dữ liệu", "count" => 1],
];
$selectedTopic = "Mạng máy tính";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ</title>
  <style>
    :root {
      --navy: #0a2d52;
      --navy-2: #123c69;
      --bg: #f4f7fb;
      --card: #ffffff;
      --panel: #f1f4f8;
      --text: #0f172a;
      --muted: #64748b;
      --border: #cbd5e1;
      --border-soft: #e2e8f0;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
    }

    .topbar {
      background: var(--navy);
      color: #fff;
      padding: 12px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 700;
      font-size: 15px;
      letter-spacing: 0.3px;
    }

    .brand-badge {
      width: 24px;
      height: 24px;
      border-radius: 5px;
      background: #fff;
      color: var(--navy);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 13px;
    }

    .nav-group {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .nav-btn {
      background: transparent;
      color: #e2e8f0;
      border: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 6px;
      padding: 6px 12px;
      font-size: 13px;
      cursor: pointer;
    }

    .nav-btn:hover { background: rgba(255, 255, 255, 0.12); }

    .nav-btn.active {
      background: #fff;
      color: var(--navy);
      border-color: #fff;
      font-weight: 600;
    }

    .user-pill {
      background: var(--navy-2);
      color: #f8fafc;
      border-radius: 999px;
      padding: 6px 14px;
      font-size: 13px;
      white-space: nowrap;
    }

    .page-wrap {
      max-width: 1080px;
      margin: 36px auto;
      padding: 0 20px;
    }

    .main-card {
      background: var(--card);
      border: 1px solid var(--border-soft);
      border-radius: 14px;
      padding: 32px 36px;
      box-shadow: 0 8px 28px rgba(15, 23, 42, 0.04);
    }

    h2 {
      margin: 0 0 6px;
      font-size: 24px;
      font-weight: 700;
    }

    .subtitle {
      margin: 0 0 24px;
      color: var(--muted);
      font-size: 14px;
    }

    .topics-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 14px;
      margin-bottom: 22px;
    }

    .topic-card {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 16px 18px;
      cursor: pointer;
      text-align: left;
      transition: border-color 0.15s ease, background 0.15s ease;
    }

    .topic-card:hover { border-color: var(--navy); }

    .topic-card.active {
      border: 1.5px solid var(--navy);
      background: #eef3f9;
    }

    .topic-title {
      font-size: 15px;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 6px;
    }

    .topic-count {
      font-size: 13px;
      color: var(--muted);
    }

    .cfg-box {
      background: var(--panel);
      border: 1px solid var(--border-soft);
      border-radius: 10px;
      padding: 18px 20px;
      margin-bottom: 24px;
    }

    .cfg-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
    }

    .field label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 8px;
    }

    .field select {
      width: 100%;