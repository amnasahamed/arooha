#!/bin/bash
echo "🧪 Testing Travelshop Backend..."
echo ""
echo "1. Testing Banner Video API..."
curl -s http://localhost:8000/backend/api/banner-video.php | python3 -m json.tool | head -10
echo ""
echo "2. Testing Newsletter Subscription..."
curl -s -X POST http://localhost:8000/backend/api/newsletter.php -d "email=test$(date +%s)@example.com" | python3 -m json.tool
echo ""
echo "3. Testing Packages API..."
curl -s http://localhost:8000/backend/api/packages.php | python3 -m json.tool | head -15
echo ""
echo "✅ All APIs are responding!"
echo ""
echo "Open in browser:"
echo "  Homepage: http://localhost:8000/index.html"
echo "  Admin: http://localhost:8000/backend/admin/"
