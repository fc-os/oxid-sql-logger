# oxid-sql-logger
Overwrite sql logger for debugging / performance optimization

## usage
 - copy contents of /vendor/oxid-esales/oxideshop-ce/source/Internal/Framework/Database/Logger/NullLogger.php with content of NullLogger.php
 - add COOKIE "SQL_LOG"
 - check log/sql_<date>.log