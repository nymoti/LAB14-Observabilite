# LAB 14 — Observabilité des API

Prometheus collecte les métriques des trois API. Grafana présente les tableaux de bord, Loki centralise les journaux et Tempo reçoit les traces OpenTelemetry d’Express. Alertmanager transmet les alertes au webhook local.

## Installation

Générer une clé Laravel et définir `APP_KEY` dans `.env`.

```bash
php -r "echo 'base64:'.base64_encode(random_bytes(32));"
docker compose up --build -d
```

Ouvrir Grafana sur `http://localhost:3000` avec `admin/admin`, puis Prometheus sur `http://localhost:9090`. Les trois tableaux de bord sont dans **Projet Backend - Observabilité**. Express écoute sur le port hôte 8082. Si le Lab 12 occupe le port 3000, définir par exemple `GRAFANA_PORT=3001`.

## Validation

1. Lancer `k6 run load/node.js` pour envoyer 100 requêtes par seconde à Express. Rechercher ensuite les traces de `nodejs-backend` dans Tempo. La route `/api/products/analytics` alimente l’histogramme SQL.
2. Exécuter `bash load/spring-errors.sh` pour provoquer des erreurs Spring. Dans Grafana Explore, utiliser `{container_name="spring-backend"} | json | status=500`. Vérifier l’alerte dans Prometheus et suivre la notification dans les journaux d’Express.
3. Exécuter `docker stop laravel-backend`, puis interroger `up{job="laravel-app"}` après un intervalle de collecte. Relancer le conteneur avec `docker start laravel-backend`.

### Exemples PromQL

```promql
sum by (status) (rate(nodejs_http_requests_total[5m]))
sum(increase(http_server_requests_seconds_count{job="spring-app"}[10m]))
histogram_quantile(0.95, sum by (le) (rate(nodejs_http_request_duration_seconds_bucket[5m])))
rate(laravel_eloquent_sql_duration_seconds_sum[5m]) / clamp_min(rate(laravel_eloquent_sql_duration_seconds_count[5m]), 0.000001)
```

## Résultats sur Docker Desktop

- k6 a envoyé 12 001 requêtes en deux minutes à 100,01 requêtes/s. Toutes ont reçu un statut HTTP 200. Le p95 était de 4,04 ms.
- Prometheus a collecté les trois API. La valeur `up` de Laravel est passée à 0 après l’arrêt du conteneur, puis celui-ci a été relancé.
- Loki a reçu les erreurs Spring, Tempo a enregistré les traces Express et le webhook a reçu la notification d’Alertmanager.

![Alerte SpringHigh5xxRate déclenchée dans Prometheus](docs/captures/spring-5xx-alert.png)

## Journaux structurés

Les champs JSON permettent de filtrer sur le statut et d’agréger par route dans Loki. Les messages libres sont pratiques à lire dans un terminal, mais une modification du texte peut casser une recherche. Les traces multilignes sont aussi plus difficiles à regrouper. Conserver des noms et des types de champs stables et laisser les identifiants de trace dans les champs JSON.
