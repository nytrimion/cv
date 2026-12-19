# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a PHP-based CV generation system for creating professional resumes in multiple languages (French and English) with HTML/CSS styling optimized for PDF conversion. The project is designed to streamline CV editing and generation for different job targets (senior dev, lead, staff positions).

## PDF Generation
- Use browser's "Print to PDF" functionality
- Print styles are optimized for A4 format
- Colors and backgrounds are preserved with `color-adjust: exact`

## Content Updates
- **CRITICAL**: Maintain consistency between French and English versions - every change must be applied to both languages (`templates/experiences/en/` AND `templates/experiences/fr/`, `templates/positions/*/cv-en.php` AND `cv-fr.php`)
- **Conciseness requirement**: Keep experience descriptions very concise to fit 2-page PDF format - prioritize impact over details
