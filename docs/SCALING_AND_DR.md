# Scaling & Disaster Recovery Plan

## 1. Horizontal Scaling Strategy

### API Layer
- **Auto-Scaling**: Kubernetes HPA (Horizontal Pod Autoscaler) configured to scale `api` pods when CPU > 70%.
- **Load Balancing**: AWS ALB or Nginx Ingress distributes traffic round-robin.
- **Session State**: Explicitly offloaded to **Redis** to ensure stateless API containers.

### Background Workers
- **Queue Separation**: Dedicated `worker` containers for `high` vs `default` queues.
- **Scaling Metric**: Scale workers based on `Redis Queue Depth` (e.g., if pending jobs > 1000, add worker).

### Database
- **Read Replicas**: All `DashboardService` and `ReportingService` queries routed to Read Replicas.
- **Connection Pooling**: Use **PgBouncer** (if switching to Postgres) or ProxySQL for MySQL to handle high concurrency.

---

## 2. Disaster Recovery (DR)

### Backup Schedule
- **Database**:
    - **Point-in-Time Recovery (PITR)**: Enabled (e.g., AWS RDS automated backups) with 5-minute restoration granularity.
    - **Daily Snapshots**: Stored in Cross-Region S3 Bucket (Retention: 30 days).
- **Audit Logs**:
    - **Real-time**: Shipped to centralized logging (ELK/CloudWatch).
    - **Archival**: Compressed and moved to Glacier/Cold Storage after 90 days.

### Scenario: Primary Region Failure
1.  **Detection**: CloudWatch Alarm triggers "Region Unhealthy" alert.
2.  **Failover**:
    - **DNS**: Route53 fails over to Secondary Region (Passive DR).
    - **Database**: Promote Cross-Region Read Replica to Primary.
    - **RTO**: Target < 60 minutes.
    - **RPO**: Target < 5 minutes data loss.

### Scenario: Ransomware / Data Corruption
1.  **Isolation**: Immediately cut access to compromised instances.
2.  **Restore**: Restore Database from the last known good Snapshot (Immutable Backups).
3.  **Audit**: Analyze Audit Logs to trace entry point.

---

## 3. Edge Resilience (Branch Offline)

- **Local Gateway**: Each branch has an Intel NUC running the `gateway` container.
- **Sync Protocol**:
    - **Online**: Gateway proxies requests to Cloud API.
    - **Offline**: Gateway authenticates against cached `Allowlist`. Logs functionality stored locally.
    - **Recovery**: Upon reconnection, Gateway pushes batched logs to Cloud API via `POST /sync/batch`.
