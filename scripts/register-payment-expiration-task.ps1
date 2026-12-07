$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $PSScriptRoot
$phpPath = (Get-Command php.exe).Source
$yiiPath = Join-Path $projectRoot 'yii'
$taskName = 'ZoraMusik-ExpireUnpaidReservations'

$action = New-ScheduledTaskAction `
    -Execute $phpPath `
    -Argument ('"{0}" pemesanan/expire-payments' -f $yiiPath) `
    -WorkingDirectory $projectRoot

$trigger = New-ScheduledTaskTrigger `
    -Once `
    -At (Get-Date).AddMinutes(1) `
    -RepetitionInterval (New-TimeSpan -Minutes 1) `
    -RepetitionDuration (New-TimeSpan -Days 3650)
$settings = New-ScheduledTaskSettingsSet -StartWhenAvailable -ExecutionTimeLimit (New-TimeSpan -Minutes 5)

Register-ScheduledTask `
    -TaskName $taskName `
    -Action $action `
    -Trigger $trigger `
    -Settings $settings `
    -Description 'Membatalkan pesanan Zora Musik yang melewati batas pembayaran satu jam.' `
    -Force | Out-Null

Write-Output "Task '$taskName' terdaftar untuk memeriksa pembayaran setiap menit."
