#!/bin/bash

# Shikkha Britti GitHub Push Script
# This script helps push the deployment package to GitHub

echo "🚀 Shikkha Britti GitHub Deployment Script"
echo "=========================================="

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

# Repository details
REPO_URL="https://github.com/nusaiba-m09/ShikkhaBrittiOct01.git"
BRANCH_NAME="Sep30"
DEPLOY_DIR="shikkha_britti_deployment_20251001_005506"

echo -e "${BLUE}📋 Repository URL:${NC} $REPO_URL"
echo -e "${BLUE}📋 Branch Name:${NC} $BRANCH_NAME"
echo -e "${BLUE}📋 Deployment Directory:${NC} $DEPLOY_DIR"
echo ""

# Check if deployment directory exists
if [ ! -d "$DEPLOY_DIR" ]; then
    echo -e "${RED}❌ Deployment directory not found: $DEPLOY_DIR${NC}"
    echo "Please run prepare_github_deployment.sh first"
    exit 1
fi

echo -e "${YELLOW}⚠️  IMPORTANT: Before running this script, you need:${NC}"
echo "1. Create a GitHub repository at: https://github.com/nusaiba-m09/ShikkhaBrittiOct01"
echo "2. Generate a Personal Access Token (if not using SSH)"
echo "3. Have git installed and configured"
echo ""

read -p "Do you have GitHub repository created and ready? (y/n): " -n 1 -r
echo
if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    echo -e "${YELLOW}Please create your GitHub repository first, then run this script.${NC}"
    exit 1
fi

echo -e "${BLUE}🔧 Setting up Git in deployment directory...${NC}"

cd "$DEPLOY_DIR"

# Initialize git if not already done
if [ ! -d ".git" ]; then
    echo "Initializing Git repository..."
    git init
    echo -e "${GREEN}✅ Git repository initialized${NC}"
else
    echo -e "${YELLOW}⚠️  Git repository already exists${NC}"
fi

# Add remote if not exists
if ! git remote get-url origin >/dev/null 2>&1; then
    echo "Adding remote repository..."
    git remote add origin "$REPO_URL"
    echo -e "${GREEN}✅ Remote repository added${NC}"
else
    echo -e "${YELLOW}⚠️  Remote repository already exists${NC}"
fi

# Create and switch to branch
echo "Creating and switching to $BRANCH_NAME branch..."
git checkout -b "$BRANCH_NAME" 2>/dev/null || git checkout "$BRANCH_NAME" 2>/dev/null || echo "Branch might already exist"

echo -e "${GREEN}✅ Switched to branch: $BRANCH_NAME${NC}"

# Add all files
echo "Adding files to Git..."
git add .

# Check if there are files to commit
if git diff --cached --quiet; then
    echo -e "${YELLOW}⚠️  No new files to commit${NC}"
else
    # Commit files
    echo "Committing files..."
    git commit -m "Initial deployment - Shikkha Britti scholarship management system

- Complete Laravel 8+ application
- Database backup included
- Committee Member role and accounts configured
- Ready for cPanel deployment
- Includes comprehensive documentation

Features:
- Student management system
- Scholarship application processing
- Monthly statement generation
- Payment tracking and management
- Role-based access control
- PDF generation and Excel export

Database: shikkha_britti_db_backup_2025-09-30_01-55-58.sql"

    echo -e "${GREEN}✅ Files committed successfully${NC}"
fi

# Push to GitHub
echo "Pushing to GitHub..."
echo -e "${YELLOW}⚠️  You may be prompted for GitHub credentials${NC}"
echo -e "${YELLOW}⚠️  Use your GitHub username and Personal Access Token (not password)${NC}"
echo ""

if git push -u origin "$BRANCH_NAME"; then
    echo -e "${GREEN}✅ Successfully pushed to GitHub!${NC}"
    echo -e "${BLUE}🌐 Repository URL:${NC} $REPO_URL"
    echo -e "${BLUE}📋 Branch:${NC} $BRANCH_NAME"
    echo ""
    echo -e "${GREEN}🎉 Your Shikkha Britti application is now on GitHub!${NC}"
    echo ""
    echo -e "${BLUE}📋 Next Steps:${NC}"
    echo "1. Visit your repository: $REPO_URL"
    echo "2. Switch to '$BRANCH_NAME' branch"
    echo "3. Verify all files are uploaded"
    echo "4. Follow CPANEL_DEPLOYMENT_GUIDE.md for deployment"
else
    echo -e "${RED}❌ Failed to push to GitHub${NC}"
    echo ""
    echo -e "${YELLOW}🔧 Troubleshooting:${NC}"
    echo "1. Check your internet connection"
    echo "2. Verify GitHub repository exists"
    echo "3. Ensure you have proper permissions"
    echo "4. Try using GitHub Personal Access Token"
    echo "5. Check if branch name conflicts"
    echo ""
    echo -e "${BLUE}📋 Alternative Methods:${NC}"
    echo "1. Upload files manually via GitHub web interface"
    echo "2. Use GitHub Desktop application"
    echo "3. Upload the ZIP file as a release"
fi

echo ""
echo -e "${BLUE}📚 Documentation:${NC}"
echo "- CPANEL_DEPLOYMENT_GUIDE.md - Complete deployment instructions"
echo "- GITHUB_DEPLOYMENT_INSTRUCTIONS.md - GitHub upload guide"
echo "- DEPLOYMENT_README.md - Quick start guide"
