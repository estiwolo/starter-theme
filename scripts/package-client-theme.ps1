param(
	[Parameter(Mandatory = $true)]
	[string]$ThemeName,

	[string]$ThemeSlug = "",

	[string]$Author = "Esti Wolo"
)

$ErrorActionPreference = "Stop"

$themeRoot = Resolve-Path (Join-Path $PSScriptRoot "..")
$themeRoot = $themeRoot.Path

if (-not $ThemeSlug) {
	$ThemeSlug = $ThemeName.ToLowerInvariant()
	$ThemeSlug = $ThemeSlug -replace "[^a-z0-9]+", "-"
	$ThemeSlug = $ThemeSlug.Trim("-")
}

if (-not $ThemeSlug) {
	throw "Theme slug could not be created. Pass -ThemeSlug manually."
}

$distDir = Join-Path $themeRoot "dist"
$buildDir = Join-Path $distDir $ThemeSlug
$zipPath = Join-Path $distDir "$ThemeSlug.zip"

if (Test-Path $buildDir) {
	Remove-Item -LiteralPath $buildDir -Recurse -Force
}

if (Test-Path $zipPath) {
	Remove-Item -LiteralPath $zipPath -Force
}

New-Item -ItemType Directory -Path $distDir -Force | Out-Null
New-Item -ItemType Directory -Path $buildDir -Force | Out-Null

$excludeDirs = @(".git", "dist", "_reference-acf-v3-pack")

Get-ChildItem -LiteralPath $themeRoot -Force | Where-Object {
	$excludeDirs -notcontains $_.Name
} | ForEach-Object {
	Copy-Item -LiteralPath $_.FullName -Destination $buildDir -Recurse -Force
}

$stylePath = Join-Path $buildDir "style.css"
$style = Get-Content -LiteralPath $stylePath -Raw
$style = $style -replace "Theme Name:\s*.*", "Theme Name: $ThemeName"
$style = $style -replace "Author:\s*.*", "Author: $Author"
Set-Content -LiteralPath $stylePath -Value $style -NoNewline

$editorStylePath = Join-Path $buildDir "css\editor-style.css"
$editorStyle = Get-Content -LiteralPath $editorStylePath -Raw
$editorStyle = $editorStyle -replace '@import\s+"/wp-content/themes/[^"]+/css/global\.css";', "@import `"/wp-content/themes/$ThemeSlug/css/global.css`";"
Set-Content -LiteralPath $editorStylePath -Value $editorStyle -NoNewline

$functionsPath = Join-Path $buildDir "functions.php"
$functions = Get-Content -LiteralPath $functionsPath -Raw
$functions = $functions -replace "define\(\s*'CHILD_THEME_NAME'\s*,\s*'[^']*'\s*\);", "define( 'CHILD_THEME_NAME', '$ThemeName' );"
$functions = $functions -replace "define\(\s*'CHILD_THEME_URL'\s*,\s*'[^']*'\s*\);", "define( 'CHILD_THEME_URL', '' );"
Set-Content -LiteralPath $functionsPath -Value $functions -NoNewline

Compress-Archive -LiteralPath $buildDir -DestinationPath $zipPath -Force

Write-Host "Created theme folder: $buildDir"
Write-Host "Created theme ZIP:    $zipPath"
