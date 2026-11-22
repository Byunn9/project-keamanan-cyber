-- Run this once in Neon SQL Editor before deploying the Vercel version.
-- CodeIgniter stores session data here so sessions survive separate serverless invocations.
CREATE TABLE IF NOT EXISTS public.ci_sessions (
    id VARCHAR(128) PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    timestamp TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data TEXT NOT NULL
);

CREATE INDEX IF NOT EXISTS ci_sessions_timestamp_idx
    ON public.ci_sessions (timestamp);
