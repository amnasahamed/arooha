#!/bin/bash

# Colors
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo "${GREEN}========================================${NC}"
echo "${GREEN}  Travelshop Backend - Local Server${NC}"
echo "${GREEN}========================================${NC}"
echo ""

# Check if setup was run
if [ ! -f "backend/config/database.local.php" ]; then
    echo "${YELLOW}⚠ Local configuration not found!${NC}"
    echo "Please run setup first:"
    echo "  ./setup-local.sh"
    echo ""
    exit 1
fi

echo "${BLUE}Starting PHP Development Server...${NC}"
echo ""
echo "🌐 Website: ${GREEN}http://localhost:8000${NC}"
echo "🔐 Admin Panel: ${GREEN}http://localhost:8000/backend/admin/${NC}"
echo "📡 API: ${GREEN}http://localhost:8000/backend/api/${NC}"
echo ""
echo "Admin Credentials:"
echo "  Username: ${YELLOW}admin${NC}"
echo "  Password: ${YELLOW}admin123${NC}"
echo ""
echo "${BLUE}Press Ctrl+C to stop the server${NC}"
echo ""
echo "=========================================="
echo ""

# Start PHP server
php -S localhost:8000
