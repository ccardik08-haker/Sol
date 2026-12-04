@echo off
chcp 65001 >nul
"C:\Program Files\PostgreSQL\17\bin\pg_ctl.exe" -D "%~dp0..\pgdata" stop
