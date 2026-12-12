export interface User {
    id: number;
    name: string;
    email: string;
}

export interface PingCheck {
    id: number;
    monitor_id: number;
    status_code: number | null;
    response_time_ms: number | null;
    is_up: boolean;
    created_at: string;
}

export interface Incident {
    id: number;
    monitor_id: number;
    started_at: string;
    resolved_at: string | null;
    reason: string | null;
}

export interface Monitor {
    id: number;
    user_id: number;
    name: string;
    url: string;
    frequency_minutes: number; 
    is_active: boolean;
    last_checked_at: string | null;
    
    user?: User;
    ping_checks?: PingCheck[];
    incidents?: Incident[];
}

