<?php

$files = [
    'resources/views/livewire/hr/distribution/index.blade.php',
    'resources/views/livewire/hr/problematic/index.blade.php',
    'resources/views/livewire/hr/stock/index.blade.php',
    'resources/views/livewire/hr/verification/index.blade.php',
    'resources/views/livewire/operasional/completed/index.blade.php',
    'resources/views/livewire/operasional/incoming/index.blade.php',
    'resources/views/livewire/operasional/processing/index.blade.php',
    'resources/views/livewire/staff/operational/returned.blade.php',
    'resources/views/livewire/staff/operational/sent.blade.php',
    'resources/views/livewire/staff/yellow-cart/index.blade.php',
];

$badge = <<<'EOD'
                                    @if(isset($account->is_re_raised) && $account->is_re_raised)
                                        <div class="mt-1 inline-flex items-center gap-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider w-max">
                                            Sedang Dinaikan Ulang
                                        </div>
                                    @endif
EOD;

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        
        if (strpos($content, 'Sedang Dinaikan Ulang') !== false) {
            echo "Skipping $file, already has badge.\n";
            continue;
        }

        // We try to insert the badge after the email or username rendering
        // Many files have: <div class="text-white font-medium">{{ $account->tiktok_username ?? '-' }}</div>
        // Some have google_email below it. We can just append the badge below the tiktok_username block.
        
        $lines = explode("\n", $content);
        $newLines = [];
        foreach ($lines as $line) {
            $newLines[] = $line;
            if (strpos($line, '{{ $account->tiktok_username') !== false || strpos($line, '{{ $account->tiktok_username ? Str::start') !== false) {
                // Check if the next line is google_email, if so, we wait for that line instead? 
                // Or just put it right after username. Putting it right after username is fine.
                // Wait, if it has google_email, let's put it after google_email.
            }
        }
        
        // Let's use preg_replace to put it after the block that prints tiktok_username.
        // Or actually, doing it by line is easier.
        // Let's just find `{{ $account->tiktok_username` and we add the badge after the `</div>`
        $pattern = '/(<div[^>]*>.*?\{\{\s*\$account->tiktok_username.*?\n?(.*?google_email.*?\n?)?.*?<\/div>)/is';
        // It's safer to just look for the line with tiktok_username, find the closing div on that line, and insert on the next line.
        
        $finalLines = [];
        $inserted = false;
        for ($i=0; $i<count($lines); $i++) {
            $finalLines[] = $lines[$i];
            if (!$inserted && strpos($lines[$i], 'tiktok_username') !== false) {
                // If there is an email below it, let it pass and insert after email?
                // Let's just insert it here.
                
                // Check if next line contains google_email
                if (isset($lines[$i+1]) && strpos($lines[$i+1], 'google_email') !== false) {
                    $finalLines[] = $lines[$i+1];
                    // check if next next line is password (like in account index)
                    if (isset($lines[$i+2]) && strpos($lines[$i+2], 'google_password') !== false) {
                        $finalLines[] = $lines[$i+2];
                        $i += 2;
                    } else {
                        $i++;
                    }
                }
                
                $finalLines[] = $badge;
                $inserted = true;
            }
        }
        
        file_put_contents($path, implode("\n", $finalLines));
        echo "Updated $file\n";
    }
}
