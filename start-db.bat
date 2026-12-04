@echo off
chcp 65001 >nul
"C:\Program Files\PostgreSQL\17\bin\pg_ctl.exe" -D "%~dp0..\pgdata" -o "-p 5433" -l "%~dp0..\pgdata\server.log" start
