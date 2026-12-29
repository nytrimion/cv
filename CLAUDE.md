# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

PHP-based CV generator rendering resumes in French and English for several target positions (senior backend, tech lead), with HTML/CSS optimized for PDF conversion.

Read `README.md` for the architecture: directory structure, mini framework, translation and override mechanisms, and the generation API.

## PDF Generation
- Use browser's "Print to PDF" functionality
- Print styles are optimized for A4 format, 2 pages maximum
- Colors and backgrounds are preserved with `color-adjust: exact`
- The user checks the layout himself, do not measure it

## Content Updates
- **CRITICAL**: Every content change must be applied to all languages. Use the `cv-sync` skill to detect and propose the counterpart changes.
- **Conciseness requirement**: Keep experience descriptions very concise to fit the 2-page PDF format, prioritize impact over details
- **Writing rules**: US English spelling, never use the em dash
- `docs/` holds temporary documents: never maintain nor synchronize them