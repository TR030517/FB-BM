@echo off
chcp 65001 >nul
echo ========================================
echo   初始化配置与密钥权限检查...
echo ========================================

:: 定义文件路径（请确保路径正确，如果不正确可自行修改）
set "PRIVATE_KEY=D:\密钥\Asian Red Massage.pem"
set "LOCAL_FILE=D:\360MoveData\Users\Administrator\Desktop\清洗Token\fb_auto_poster.php"
set "REMOTE_USER=ubuntu"
set "REMOTE_HOST=54.193.35.7"
set "REMOTE_DIR=/var/www/334sunspa/"

:: 修复 Windows 下 SSH 密钥权限过高导致被拒绝的问题（重要）
icacls "%PRIVATE_KEY%" /inheritance:r >nul 2>&1
icacls "%PRIVATE_KEY%" /grant:r "%USERNAME%":"(R)" >nul 2>&1

echo ========================================
echo   正在将 fb_auto_poster.php 上传到服务器...
echo ========================================

:: 执行 SCP 上传（加上 StrictHostKeyChecking=no 防止跳出确认提示）
scp -i "%PRIVATE_KEY%" -o StrictHostKeyChecking=no "%LOCAL_FILE%" %REMOTE_USER%@%REMOTE_HOST%:%REMOTE_DIR%

echo.
echo ========================================
echo   上传完成！正在服务器上执行 PHP 脚本...
echo ========================================

:: 执行 SSH 远程命令
ssh -i "%PRIVATE_KEY%" -o StrictHostKeyChecking=no %REMOTE_USER%@%REMOTE_HOST% "cd /var/www/334sunspa && php fb_auto_poster.php"

echo.
echo ========================================
echo   全部操作执行完毕！您可以关闭此窗口。
echo ========================================
pause