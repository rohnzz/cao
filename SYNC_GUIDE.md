# Auditionee Records ↔ Submissions Status Sync Guide

This guide explains how to synchronize **status only** between the auditionee records (audition registrations) and the submissions management system.

## Overview

The system provides sync commands to handle **status synchronization only**:

1. **Auditionee → Submissions**: Sync auditionee status to submission records
2. **Submissions → Auditionee**: Sync submission status to auditionee records  
3. **Bidirectional**: Sync status in both directions

**Important**: All detailed information (name, email, program, institute, year, gender) is kept in auditionee records. Only status is synced between systems.

## Available Commands

### 1. Main Sync Command
```bash
php artisan sync:auditionee-submissions {direction} [options]
```

**Directions:**
- `to-submissions`: Sync auditionee status to submissions
- `to-auditionee`: Sync submission status to auditionee records
- `both`: Sync status in both directions

**Options:**
- `--force`: Force sync even if records already exist
- `--dry-run`: Show what would be synced without making changes

### 2. Individual Direction Commands
```bash
# Sync auditionee status to submissions
php artisan sync:auditionee-to-submissions [--force]

# Sync submission status to auditionee
php artisan sync:submissions-to-auditionee [--force]
```

## Usage Examples

### 1. Test Status Sync (Dry Run)
```bash
# See what status would be synced from auditionee to submissions
php artisan sync:auditionee-submissions to-submissions --dry-run

# See what status would be synced from submissions to auditionee
php artisan sync:auditionee-submissions to-auditionee --dry-run
```

### 2. Perform Actual Status Sync
```bash
# Sync auditionee status to submissions
php artisan sync:auditionee-submissions to-submissions

# Sync submission status to auditionee records
php artisan sync:auditionee-submissions to-auditionee

# Sync status in both directions
php artisan sync:auditionee-submissions both
```

### 3. Force Status Sync (Overwrite Existing)
```bash
# Force sync status even if records already exist
php artisan sync:auditionee-submissions to-submissions --force
```

## Status Mapping

### Status Mapping Only

**Auditionee → Submissions:**
- `registered` → `pending`
- `approved` → `approved`
- `rejected` → `rejected`

**Submissions → Auditionee:**
- `pending` → `registered`
- `reviewed` → `registered`
- `approved` → `approved`
- `rejected` → `rejected`

## What Gets Synced

### ✅ Status Only
- **Auditionee status** ↔ **Submission status**
- Status mapping between the two systems
- No other data is transferred

### ❌ What's NOT Synced
- **Name, Email, Program, Institute, Year, Gender** - All kept in auditionee records
- **Phone, Audition Details, Previous Experience, Notes** - Not synced
- **File paths, Dates, Contact info** - Not synced
- **Any other detailed information** - Preserved in auditionee records

## Auditionee Record Fields

The auditionee records contain the following detailed information:

### **Personal Information:**
- **Name** - Student's full name
- **Email** - Student's email address
- **Phone** - Contact phone number
- **Gender** - Male, Female, Other

### **Academic Information:**
- **Institute** - Institution name (e.g., "DSSC Main Campus")
- **Program** - Program name (e.g., "DSSC Musikero", "DSSC Teatro - Modern DT")
- **Year Level** - Academic year (e.g., "1st Year", "2nd Year", "3rd Year", "4th Year")

### **Audition Information:**
- **Audition Details** - Specific audition requirements and details
- **Previous Experience** - Student's background and experience
- **Status** - Current status (registered, approved, rejected)
- **Notes** - Additional notes and comments

## Use Cases

### 1. Status Tracking
When you want to track the status of auditionee records in the submissions system:
```bash
php artisan sync:auditionee-submissions to-submissions
```

### 2. Status Updates
When submission status changes need to reflect in auditionee records:
```bash
php artisan sync:auditionee-submissions to-auditionee
```

### 3. Bidirectional Status Sync
To keep status synchronized in both systems:
```bash
php artisan sync:auditionee-submissions both
```

### 4. Testing Status Changes
Before making actual status changes, test with dry run:
```bash
php artisan sync:auditionee-submissions to-submissions --dry-run
```

## Important Notes

1. **Status Only**: The sync only handles status synchronization
2. **Data Preservation**: All detailed information remains in auditionee records
3. **Complete Information**: Auditionee records contain all details (name, email, program, institute, year, gender)
4. **No Data Loss**: Detailed information is never overwritten
5. **Testing**: Always use `--dry-run` first to see what status changes would be made

## Troubleshooting

### No Records Found
- Check if there are actual auditionee records or submissions in the database
- Verify the data exists in the correct tables

### User Not Found
- Ensure auditionee records exist in both systems before syncing status
- Check email addresses match between systems

### Status Mismatches
- Review the status mapping logic in the sync commands
- Check if the status values match expectations
- Use `--dry-run` to preview status changes before applying them

## Data Flow

```
Auditionee Records (Complete Info) ←→ Submissions (Status Only)
├── Name, Email, Phone, Gender
├── Institute, Program, Year Level
├── Audition Details, Previous Experience, Notes
└── Status ←→ Status (Only this syncs)
``` 