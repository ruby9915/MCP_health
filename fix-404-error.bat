@echo off
chcp 65001 >nul
title HealthCount 404 에러 자동 수정 도구
color 0A

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║                                                            ║
echo ║     🏋️ HealthCount 404 에러 자동 수정 도구               ║
echo ║                                                            ║
echo ╚════════════════════════════════════════════════════════════╝
echo.
echo 이 스크립트는 다음 작업을 수행합니다:
echo  1. httpd.conf 백업
echo  2. mod_rewrite 활성화
echo  3. AllowOverride 설정 변경
echo.
echo 주의: 관리자 권한이 필요합니다!
echo.
pause

echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo [1/4] 파일 존재 확인 중...
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

if not exist "C:\xampp\apache\conf\httpd.conf" (
    echo ❌ httpd.conf 파일을 찾을 수 없습니다!
    echo    경로: C:\xampp\apache\conf\httpd.conf
    echo.
    echo XAMPP가 설치되어 있는지 확인하세요.
    echo 다른 경로에 설치했다면 스크립트를 수정해야 합니다.
    echo.
    pause
    exit /b 1
)

echo ✅ httpd.conf 파일 발견!
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo [2/4] httpd.conf 백업 중...
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

set backup_file=C:\xampp\apache\conf\httpd.conf.backup_%date:~0,4%%date:~5,2%%date:~8,2%_%time:~0,2%%time:~3,2%%time:~6,2%
set backup_file=%backup_file: =0%

copy "C:\xampp\apache\conf\httpd.conf" "%backup_file%" >nul

if %errorlevel% equ 0 (
    echo ✅ 백업 완료!
    echo    백업 파일: %backup_file%
) else (
    echo ❌ 백업 실패!
    echo    관리자 권한으로 실행했는지 확인하세요.
    pause
    exit /b 1
)
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo [3/4] mod_rewrite 활성화 중...
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

powershell -Command "(Get-Content 'C:\xampp\apache\conf\httpd.conf') -replace '#LoadModule rewrite_module', 'LoadModule rewrite_module' | Set-Content 'C:\xampp\apache\conf\httpd.conf'"

if %errorlevel% equ 0 (
    echo ✅ mod_rewrite 활성화 완료!
) else (
    echo ❌ 활성화 실패!
    pause
    exit /b 1
)
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo [4/4] AllowOverride 설정 변경 중...
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

powershell -Command "$content = Get-Content 'C:\xampp\apache\conf\httpd.conf' -Raw; $content = $content -replace '(<Directory \"C:/xampp/htdocs\">[\s\S]*?)AllowOverride None', '$1AllowOverride All'; Set-Content 'C:\xampp\apache\conf\httpd.conf' $content"

if %errorlevel% equ 0 (
    echo ✅ AllowOverride 설정 완료!
) else (
    echo ❌ 설정 실패!
    pause
    exit /b 1
)
echo.

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║                                                            ║
echo ║                    🎉 수정 완료! 🎉                        ║
echo ║                                                            ║
echo ╚════════════════════════════════════════════════════════════╝
echo.
echo 변경된 내용:
echo  ✅ mod_rewrite 모듈 활성화
echo  ✅ AllowOverride All 설정
echo  ✅ 원본 파일 백업됨
echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 다음 단계:
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo 1. XAMPP Control Panel 열기
echo 2. Apache 옆 [Stop] 버튼 클릭
echo 3. 2초 대기
echo 4. Apache 옆 [Start] 버튼 클릭
echo 5. 초록색 "Running" 확인
echo.
echo 6. 브라우저에서 테스트:
echo    http://localhost/healthcount/api/
echo.
echo 7. JSON 응답이 보이면 성공! ✅
echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo 문제가 계속되면:
echo  - docs/FIX_404_ERROR.md 참고
echo  - test-db.php로 DB 연결 확인
echo  - Apache 에러 로그 확인:
echo    C:\xampp\apache\logs\error.log
echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
pause

echo.
echo Apache를 지금 재시작하시겠습니까? (Y/N)
set /p restart="선택: "

if /i "%restart%"=="Y" (
    echo.
    echo Apache 재시작 중...
    echo.
    
    taskkill /F /IM httpd.exe >nul 2>&1
    timeout /t 2 >nul
    
    start "" "C:\xampp\apache\bin\httpd.exe"
    
    echo ✅ Apache 재시작 완료!
    echo.
    echo 브라우저에서 테스트하세요:
    echo http://localhost/healthcount/api/
    echo.
) else (
    echo.
    echo XAMPP Control Panel에서 수동으로 Apache를 재시작하세요!
    echo.
)

pause

