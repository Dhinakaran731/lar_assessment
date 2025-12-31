<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $user->name }} - Resume</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333; line-height: 1.6; }
        .header { background: #1e40af; color: white; padding: 40px 30px; text-align: center; }
        .header h1 { font-size: 32px; margin-bottom: 8px; }
        .header .info { font-size: 14px; opacity: 0.95; }
        .section { padding: 30px; border-bottom: 1px solid #e5e7eb; }
        .section:last-child { border-bottom: none; }
        .section h2 { color: #1e40af; font-size: 20px; margin-bottom: 20px; font-weight: 600; border-left: 4px solid #3b82f6; padding-left: 15px; }
        .skill-score { background: #eff6ff; padding: 20px; border-radius: 12px; border-left: 4px solid #3b82f6; margin-bottom: 20px; }
        .score-bar { background: #e5e7eb; height: 12px; border-radius: 6px; overflow: hidden; margin: 12px 0; }
        .score-fill { height: 100%; background: linear-gradient(90deg, #10b981, #059669); border-radius: 6px; }
        .skills-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px; margin-top: 15px; }
        .skill-item { background: #f8fafc; padding: 12px 16px; border-radius: 8px; text-align: center; border: 1px solid #e2e8f0; }
        .resume-content { background: #f8fafc; padding: 25px; border-radius: 12px; border-left: 4px solid #6b7280; font-size: 14px; white-space: pre-wrap; line-height: 1.7; }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <h1>{{ $resume['name'] ?? $user->name }}</h1>
        @if($resume['email'] ?? false)
            <div class="info">{{ $resume['email'] }}</div>
        @endif
    </div>

    <!-- SKILLS SCORE -->
    <div class="section">
        <h2>Skills Match Score</h2>
        <div class="skill-score">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span>Score: {{ $resume['skill_score'] ?? 0 }} / {{ $resume['threshold_score'] ?? 50 }}</span>
                <span>{{ round((($resume['skill_score'] ?? 0) / ($resume['threshold_score'] ?? 50)) * 100) }}%</span>
            </div>
            <div class="score-bar" style="width: 100%;">
                <div class="score-fill" style="width: {{ min(100, (($resume['skill_score'] ?? 0) / ($resume['threshold_score'] ?? 50)) * 100) }}%;"></div>
            </div>
            @if(($resume['is_valid'] ?? 0) == 1)
                <div style="margin-top: 10px; color: #059669; font-size: 13px; font-weight: 500;">
                    ✅ Skills match job requirements
                </div>
            @endif
        </div>
    </div>

    <!-- MATCHED SKILLS -->
    @if(!empty($resume['matched_skills']))
        <div class="section">
            <h2>Matched Skills</h2>
            <div class="skills-grid">
                @foreach($resume['matched_skills'] as $skill)
                    <div class="skill-item">
                        <div style="font-weight: 600; color: #1e40af;">{{ $skill['name'] ?? 'Unknown' }}</div>
                        <div style="font-size: 12px; color: #64748b;">{{ $skill['weight'] ?? 0 }} points</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- FULL RESUME CONTENT -->
    <div class="section">
        <h2>Resume Content</h2>
        <div class="resume-content">
            {{ $resume['parsed_text'] ?? 'No content available' }}
        </div>
    </div>
</body>
</html>
