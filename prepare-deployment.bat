@echo off
chcp 65001 >nul
title HealthCount 배포 준비 도구
color 0E

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║                                                            ║
echo ║     🚀 HealthCount 닷홈 배포 준비 도구                    ║
echo ║                                                            ║
echo ╚════════════════════════════════════════════════════════════╝
echo.
echo 이 스크립트는 배포 전 필요한 파일들을 준비합니다.
echo.
pause

echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo [1/5] 배포 폴더 생성 중...
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

set deploy_folder=C:\xampp\htdocs\healthcount_deploy
if exist "%deploy_folder%" (
    echo 기존 배포 폴더 삭제 중...
    rmdir /s /q "%deploy_folder%"
)

mkdir "%deploy_folder%"
echo ✅ 배포 폴더 생성: %deploy_folder%
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo [2/5] 필수 파일 복사 중...
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

xcopy "C:\xampp\htdocs\healthcount\api" "%deploy_folder%\api\" /E /I /Y >nul
echo ✅ api 폴더 복사 완료

xcopy "C:\xampp\htdocs\healthcount\assets" "%deploy_folder%\assets\" /E /I /Y >nul
echo ✅ assets 폴더 복사 완료

xcopy "C:\xampp\htdocs\healthcount\pages" "%deploy_folder%\pages\" /E /I /Y >nul
echo ✅ pages 폴더 복사 완료

copy "C:\xampp\htdocs\healthcount\index.html" "%deploy_folder%\" >nul
echo ✅ index.html 복사 완료

copy "C:\xampp\htdocs\healthcount\.htaccess" "%deploy_folder%\" >nul 2>&1
if %errorlevel% equ 0 (
    echo ✅ .htaccess 복사 완료
) else (
    echo ⚠️  .htaccess 파일 없음 (필요 시 수동 복사)
)

if exist "C:\xampp\htdocs\healthcount\favicon.ico" (
    copy "C:\xampp\htdocs\healthcount\favicon.ico" "%deploy_folder%\" >nul
    echo ✅ favicon.ico 복사 완료
)

echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo [3/5] 불필요한 파일 삭제 중...
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

if exist "%deploy_folder%\test-api.html" del "%deploy_folder%\test-api.html"
if exist "%deploy_folder%\test-db.php" del "%deploy_folder%\test-db.php"
if exist "%deploy_folder%\test-frontend.html" del "%deploy_folder%\test-frontend.html"
if exist "%deploy_folder%\*.md" del "%deploy_folder%\*.md"
if exist "%deploy_folder%\*.bat" del "%deploy_folder%\*.bat"

echo ✅ 테스트 파일 제거 완료
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo [4/5] 배포용 설정 파일 생성 중...
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

echo ^<?php > "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo /** >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo  * 배포용 Database 설정 >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo  * 이 파일을 Database.php로 복사하고 정보를 입력하세요 >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo  */ >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo. >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo class Database { >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo     private $host = 'localhost'; >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo     private $db_name = 'YOUR_DOTHOME_ID';  // 닷홈 아이디 입력! >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo     private $username = 'YOUR_DOTHOME_ID';  // 닷홈 아이디 입력! >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo     private $password = 'YOUR_DOTHOME_PASSWORD';  // 닷홈 비밀번호 입력! >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo     private $conn; >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo     // ... 나머지 코드는 기존 Database.php 참고 >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo } >> "%deploy_folder%\api\config\Database_TEMPLATE.php"
echo ?^> >> "%deploy_folder%\api\config\Database_TEMPLATE.php"

echo ✅ Database_TEMPLATE.php 생성 완료
echo.

echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo [5/5] 배포 가이드 복사 중...
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

if exist "C:\MCP_health\docs\DOTHOME_DEPLOYMENT_GUIDE.md" (
    copy "C:\MCP_health\docs\DOTHOME_DEPLOYMENT_GUIDE.md" "%deploy_folder%\" >nul
    echo ✅ 배포 가이드 복사 완료
)

if exist "C:\MCP_health\sql\schema.sql" (
    mkdir "%deploy_folder%\sql" 2>nul
    copy "C:\MCP_health\sql\schema.sql" "%deploy_folder%\sql\" >nul
    echo ✅ schema.sql 복사 완료
)

echo.

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║                                                            ║
echo ║                  🎉 준비 완료! 🎉                          ║
echo ║                                                            ║
echo ╚════════════════════════════════════════════════════════════╝
echo.
echo 배포 준비가 완료되었습니다!
echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 📁 배포 폴더 위치:
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo %deploy_folder%
echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 다음 단계:
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo 1. api/config/Database.php 파일 수정
echo    - $db_name: 닷홈 아이디
echo    - $username: 닷홈 아이디
echo    - $password: 닷홈 비밀번호
echo.
echo 2. api/index.php 파일 수정 (61번 줄)
echo    - $basePath = '/api';
echo.
echo 3. FileZilla로 FTP 연결
echo    - 호스트: ftp.yourid.dothome.co.kr
echo    - 사용자: yourid
echo    - 비밀번호: ******
echo.
echo 4. healthcount_deploy 폴더의 모든 파일을
echo    /html/ 폴더로 업로드
echo.
echo 5. 닷홈 phpMyAdmin에서 schema.sql 실행
echo    - https://www.dothome.co.kr/web/free/phpmyadmin.php
echo.
echo 6. 브라우저에서 테스트
echo    - http://yourid.dothome.co.kr/
echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo 📚 자세한 가이드:
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo %deploy_folder%\DOTHOME_DEPLOYMENT_GUIDE.md
echo.
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo 배포 폴더를 열겠습니까? (Y/N)
set /p open_folder="선택: "

if /i "%open_folder%"=="Y" (
    explorer "%deploy_folder%"
    echo.
    echo ✅ 폴더 열기 완료!
) else (
    echo.
    echo 나중에 직접 여세요: %deploy_folder%
)

echo.
pause

