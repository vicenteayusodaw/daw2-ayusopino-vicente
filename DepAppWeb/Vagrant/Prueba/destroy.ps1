Get-ChildItem -Directory | ForEach-Object {
    if (Test-Path "$($_.FullName)\Vagrantfile") {
        Push-Location $_.FullName
        vagrant destroy -f
        Pop-Location
    }
}