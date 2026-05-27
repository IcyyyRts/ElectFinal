<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #1e293b;
        }
        
        /* Navigation Bar */
        nav {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 0 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 2px solid #f97316;
        }
        
        nav .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }
        
        nav .logo {
            color: white;
            font-size: 1.5em;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        
        nav .logo span {
            color: #f97316;
        }
        
        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 25px;
        }
        
        /* Page Header */
        .page-header {
            margin-bottom: 40px;
        }
        
        .page-header h1 {
            font-size: 2.8em;
            font-weight: 900;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .page-header p {
            font-size: 1.1em;
            color: #64748b;
            font-weight: 500;
        }
        
        /* Alerts */
        .alerts {
            margin-bottom: 30px;
        }
        
        .alert {
            padding: 16px 24px;
            border-radius: 12px;
            background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(20, 184, 166, 0.25);
            animation: slideInDown 0.4s ease-out;
            border-left: 5px solid #06b6d4;
        }
        
        /* Main Layout - Two Column */
        .main-layout {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            align-items: flex-start;
        }
        
        /* Form Card - Sidebar */
        .form-card {
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            border: 2px solid #e2e8f0;
            position: sticky;
            top: 90px;
            animation: fadeInUp 0.6s ease-out 0.1s backwards;
        }
        
        .form-card h3 {
            color: #1e293b;
            font-size: 1.6em;
            margin-bottom: 25px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .form-group {
            margin-bottom: 22px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95em;
            transition: all 0.3s ease;
            background-color: #f8fafc;
            color: #1e293b;
            font-family: inherit;
        }
        
        input::placeholder, textarea::placeholder {
            color: #94a3b8;
        }
        
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #f97316;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn {
            padding: 12px 28px;
            border: none;
            border-radius: 10px;
            font-size: 0.95em;
            cursor: pointer;
            font-weight: 700;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            width: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(249, 115, 22, 0.25);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(249, 115, 22, 0.35);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
            color: white;
            padding: 8px 16px;
            font-size: 0.8em;
            box-shadow: 0 2px 8px rgba(20, 184, 166, 0.2);
            width: auto;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(20, 184, 166, 0.3);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #e11d48 0%, #be185d 100%);
            color: white;
            padding: 8px 16px;
            font-size: 0.8em;
            box-shadow: 0 2px 8px rgba(225, 29, 72, 0.2);
            width: auto;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.3);
        }
        
        /* Tasks Section */
        .tasks-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        .tasks-column {
            background: white;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            border: 2px solid #e2e8f0;
            animation: fadeInUp 0.6s ease-out 0.2s backwards;
        }
        
        .tasks-column h2 {
            margin-bottom: 25px;
            color: #1e293b;
            font-size: 1.4em;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 3px solid #f97316;
        }
        
        .task-count {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }
        
        .task-item {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 18px;
            margin-bottom: 16px;
            border-radius: 12px;
            border-left: 4px solid #f97316;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .task-item::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.03) 0%, transparent 100%);
            pointer-events: none;
        }
        
        .task-item.completed {
            opacity: 0.75;
            border-left-color: #14b8a6;
            background: linear-gradient(135deg, #ecfdf5 0%, #f0fdfa 100%);
        }
        
        .task-item:hover {
            transform: translateX(6px);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.12);
            border-left-color: #ea580c;
        }
        
        .task-title {
            font-weight: 700;
            color: #1e293b;
            font-size: 1.1em;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }
        
        .task-item.completed .task-title {
            text-decoration: line-through;
            color: #94a3b8;
        }
        
        .task-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.85em;
            color: #64748b;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }
        
        .task-category {
            display: inline-block;
            background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
            color: white;
            padding: 5px 12px;
            border-radius: 16px;
            font-size: 0.75em;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }
        
        .task-due-date {
            display: inline-block;
            font-weight: 500;
            color: #475569;
        }
        
        .task-overdue {
            color: #e11d48;
            font-weight: 700;
        }
        
        .task-description {
            color: #64748b;
            margin-bottom: 12px;
            font-size: 0.9em;
            line-height: 1.5;
            position: relative;
            z-index: 1;
        }
        
        .task-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            position: relative;
            z-index: 1;
        }
        
        .task-actions form {
            display: inline;
        }
        
        .empty-state {
            text-align: center;
            color: #94a3b8;
            padding: 50px 20px;
        }
        
        .empty-state p {
            font-size: 1.1em;
            font-weight: 500;
        }
        
        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .main-layout {
                grid-template-columns: 1fr;
            }
            
            .form-card {
                position: static;
            }
        }
        
        @media (max-width: 768px) {
            .tasks-section {
                grid-template-columns: 1fr;
            }
            
            .page-header h1 {
                font-size: 2em;
            }
            
            .form-card {
                padding: 25px;
            }
            
            .tasks-column {
                padding: 20px;
            }
            
            nav .nav-container {
                height: 60px;
            }
            
            nav .logo {
                font-size: 1.2em;
            }
            
            .container {
                padding: 25px 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <div class="logo">✓ Task<span>Flow</span></div>
        </div>
    </nav>
    <!-- Main Container -->
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>📋 Task Management</h1>
            <p>Stay organized and productive with your task dashboard</p>
        </div>
        
        <!-- Success Messages -->
        @if ($message = Session::get('success'))
            <div class="alerts">
                <div class="alert">✓ {{ $message }}</div>
            </div>
        @endif
        
        <!-- Main Layout -->
        <div class="main-layout">
            <!-- Create Task Form - Sidebar -->
            <div class="form-card">
                <h3>➕ New Task</h3>
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label for="title">Task Title *</label>
                        <input type="text" id="title" name="title" required placeholder="What needs to be done?">
                        @error('title')
                            <span style="color: #e11d48; font-size: 0.85em;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span style="color: #e11d48; font-size: 0.85em;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="due_date">Due Date *</label>
                        <input type="date" id="due_date" name="due_date" required>
                        @error('due_date')
                            <span style="color: #e11d48; font-size: 0.85em;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Add details (optional)"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Create Task</button>
                </form>
            </div>
            
            <!-- Tasks Section -->
            <div class="tasks-section">
                <!-- Pending Tasks -->
                <div class="tasks-column">
                    <h2>⏳ Pending Tasks <span class="task-count">{{ $pendingTasks->count() }}</span></h2>
                    
                    @if($pendingTasks->count() > 0)
                        @foreach($pendingTasks as $task)
                            <div class="task-item">
                                <div class="task-title">{{ $task->title }}</div>
                                
                                @if($task->description)
                                    <div class="task-description">{{ $task->description }}</div>
                                @endif
                                
                                <div class="task-meta">
                                    <span class="task-category">{{ $task->category->name }}</span>
                                    <span class="task-due-date @if(\Carbon\Carbon::parse($task->due_date)->isPast()) task-overdue @endif">
                                        📅 {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                                        @if(\Carbon\Carbon::parse($task->due_date)->isPast())
                                            <strong style="color: #e11d48;">(OVERDUE)</strong>
                                        @endif
                                    </span>
                                </div>
                                
                                <div class="task-actions">
                                    <form action="{{ route('tasks.toggle', $task->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success">✓ Complete</button>
                                    </form>
                                    
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">🗑️ Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <p>🎉 All clear! No pending tasks.</p>
                        </div>
                    @endif
                </div>
                
                <!-- Completed Tasks -->
                <div class="tasks-column">
                    <h2>✅ Completed Tasks <span class="task-count">{{ $completedTasks->count() }}</span></h2>
                    
                    @if($completedTasks->count() > 0)
                        @foreach($completedTasks as $task)
                            <div class="task-item completed">
                                <div class="task-title">{{ $task->title }}</div>
                                
                                @if($task->description)
                                    <div class="task-description">{{ $task->description }}</div>
                                @endif
                                
                                <div class="task-meta">
                                    <span class="task-category">{{ $task->category->name }}</span>
                                    <span class="task-due-date">📅 {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</span>
                                </div>
                                
                                <div class="task-actions">
                                    <form action="{{ route('tasks.toggle', $task->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success">↩️ Reopen</button>
                                    </form>
                                    
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">🗑️ Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <p>📌 Complete your first task to see it here!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
