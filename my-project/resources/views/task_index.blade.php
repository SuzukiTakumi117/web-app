<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>タスク一覧</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #1e293b; /* ディープネイビー */
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }
        .card {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 800px; /* 表が入りやすいように少し広めに調整 */
        }
        .logo-text {
            color: #1e293b;
            text-align: center;
            margin-bottom: 25px;
            font-size: 24px;
            font-weight: bold;
        }
        
        /* テーブルのスタイル */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            color: #1e293b;
        }
        th {
            background-color: #f8fafc;
            font-weight: bold;
            color: #475569;
        }
        
        /* 状態のバッジ（ステータス表示用） */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-done { background-color: #e2e8f0; color: #475569; } /* 済 */
        .badge-ok { background-color: #dbeafe; color: #1d4ed8; }   /* 可 */
        .badge-ng { background-color: #fee2e2; color: #b91c1c; }   /* 不可（要確認など） */

        .status-select {
            padding: 4px 6px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 12px;
            color: #1e293b;
            background-color: #ffffff;
            cursor: pointer;
        }

        .btn-create {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #1e293b;
            color: #ffffff;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            box-sizing: border-box;
            transition: background-color 0.2s;
        }
        .btn-create:hover {
            background-color: #334155;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="logo-text">タスク一覧</div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">No.</th>
                <th style="width: 40%;">内容</th>
                <th style="width: 22%;">期限</th>
                <th style="width: 28%;">状態</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->task_name }}</td>
                    <td>{{ $task->due_date }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            @if ($task->status === '済')
                                <span class="badge badge-done">済</span>
                            @elseif ($task->status === '不可')
                                <span class="badge badge-ng">不可</span>
                            @else
                                <span class="badge badge-ok">{{ $task->status }}</span>
                            @endif

                            <form action="/task/{{ $task->id }}/status" method="POST" style="margin: 0;">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="status-select" onchange="this.form.submit()">
                                    <option value="可" {{ $task->status === '可' ? 'selected' : '' }}>可</option>
                                    <option value="不可" {{ $task->status === '不可' ? 'selected' : '' }}>不可</option>
                                    <option value="済" {{ $task->status === '済' ? 'selected' : '' }}>済</option>
                                </select>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #64748b;">タスクはまだ登録されていません</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="/task/create" class="btn-create">＋ 新規タスク登録へ</a>
</div>

</body>
</html>