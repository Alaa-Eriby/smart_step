@echo off
cd C:\xampp
start apache_start.bat
start mysql_start.bat
timeout /t 3
start http://localhost/smartstep
