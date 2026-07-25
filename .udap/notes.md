# combinerail8 — Build Notes

## Decisions

- **No database**: intentional — user explicitly asked for no DB. `.env` sets DB_CONNECTION=sqlite pointing at /dev/null to silence Laravel's DB checks without a real DB.
- **PHP 8.3**: ondrej/php PPA used on Ubuntu 22.04 (PHP 8.3 is NOT in Ubuntu 22.04's base apt repos — always use the PPA).
- **Nginx + PHP-FPM**: standard Laravel VM pattern; Nginx listens on port 80, proxies to PHP 8.3-FPM unix socket.
- **t2.micro**: free-tier eligible; no load balancer; single instance.
- **Elastic IP**: used so the public IP is stable across EC2 stop/start cycles. The pipeline verify stage reads it from `terraform output -raw instance_ip`.
- **Ubuntu 22.04**: SSH_USER=ubuntu (platform os_registry convention).
- **No LB**: no ALB — Nginx fronts the app directly.

## Pipeline

- lint → test → provision → configure → verify
- Provision exports `instance_ip` (EIP); configure and verify re-read it via needs.provision.outputs or terraform output.
- Verify re-inits terraform with the same -backend-config flags (self-sufficient job rule, KNOWN PITFALL #3).

## Status

- [ ] Scaffold done
- [ ] IaC written (infra/*.tf)
- [ ] Ansible written
- [ ] validate_project run
- [ ] Repo pushed
- [ ] Deployed
