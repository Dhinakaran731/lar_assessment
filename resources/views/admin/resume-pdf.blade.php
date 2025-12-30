<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $user->name }} - Resume</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.5; color: #333; }
        .header { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 40px 30px; }
        .header h1 { font-size: 32px; margin: 0 0 10px 0; }
        .header .contact { font-size: 14px; opacity: 0.9; }
        .section { padding: 25px 30px; border-bottom: 1px solid #eee; }
        .section:last-child { border-bottom: none; }
        .section h2 { color: #1e40af; font-size: 18px; margin-bottom: 15px; font-weight: 600; }
        .skills-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 10px; }
        .skill-item { background: #eff6ff; padding: 8px 15px; border-radius: 25px; text-align: center; font-size: 13px; }
        .skill-score { background: #dbeafe; padding: 15px; border-radius: 12px; border-left: 4px solid #3b82f6; }
        .score-bar { background: #e5e7eb; height: 12px; border-radius: 6px; overflow: hidden; margin: 10px 0; }
        .score-fill { height: 100%; background: linear-gradient(90deg, #10b981, #059669); transition: width 0.3s; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $resume['name'] }}</h1>
        <div class="contact">{{ $resume['contact'] }}</div>
    </div>

    <!-- Skills Score -->
    <div class="section">
        <h2>Skills Match Score</h2>
        <div class="skill-score">
            <div class="flex justify-between items-center mb-2">
                <span>Score: {{ $resume['skill_score'] }} / {{ $resume['threshold_score'] }}</span>
                <span>{{ round(($resume['skill_score'] / $resume['threshold_score']) * 100) }}%</span>
            </div>
            <div class="score-bar">
                <div class="score-fill" style="width: {{ min(100, ($resume['skill_score'] / $resume['threshold_score']) * 100) }}%"></div>
            </div>
            @if($resume['is_valid'])
                <span style="color: #059669; font-size: 12px;">✅ Skills match job requirements</span>
            @endif
        </div>
    </div>

    <!-- Matched Skills -->
    @if(!empty($resume['skills']))
    <div class="section">
        <h2>Matched Skills</h2>
        <div class="skills-grid">
            @foreach($resume['skills'] as $skill)
                <div class="skill-item">
                    {{ $skill['name'] }}
                    <div style="font-size: 11px; opacity: 0.8;">{{ $skill['weight'] }}pts</div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Full Parsed Text -->
    <div class="section">
        <h2>Full Resume Content</h2>
        <div style="font-size: 13px; line-height: 1.7; white-space: pre-wrap;">
            {{ $resume['parsed_text'] }}
        </div>
    </div>
</body>
</html>
