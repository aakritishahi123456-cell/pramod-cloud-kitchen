# Pramod Cloud Kitchen: Infrastructure & Scaling Roadmap

This document outlines the high-performance architecture designed for hyperlocal delivery dominance in Birendranagar and beyond.

## 1. Clean Architecture (Implemented)
- **Service Layer**: Business logic isolated from Controllers/Livewire (e.g., `RiderAssignmentService`, `OrderService`).
- **Event-Driven**: Decoupled order lifecycle using Laravel Events/Listeners.
- **Queued Execution**: Heavy lifting (logistics, notifications) handled asynchronously to ensure <100ms response times for customers.

## 2. Multi-Kitchen Scalability
- **Global Scoping**: The `BelongsToKitchen` trait ensures data isolation between different branches (e.g., MWU Campus vs. Surkhet Airport branch).
- **Tenant Isolation**: Prepared for multi-database or subdomain-based tenancy.

## 3. Database Strategy
- **Indexing**: Optimized indexes for status-based queries and rider load balancing.
- **Pessimistic Locking**: Prevents race conditions during rider assignment using `lockForUpdate`.
- **Read/Write Splitting**: Ready for database clusters (Aurora/RDS) as traffic grows.

## 4. Horizontal Scaling Roadmap
- **Session/Queue**: Migrating from Database to **Redis** for sub-millisecond persistence and high-throughput job processing.
- **Stateless Web Nodes**: App is fully stateless, ready for Kubernetes/Auto-scaling Groups.
- **Storage**: Abstracted via Laravel Flysystem; ready for AWS S3 or DigitalOcean Spaces.

## 5. API-First Foundation
- **RESTful v1**: Fully versioned API layer using `JsonResources` for mobile app (Flutter/React Native) parity.
- **Sanctum Auth**: Secure, token-based authentication for third-party integrations and mobile clients.
