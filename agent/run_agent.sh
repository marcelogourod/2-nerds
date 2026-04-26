#!/bin/bash
# 2 Nerds Agent - Run Script (Linux/Mac)

echo ""
echo "================================================"
echo "  2 Nerds Agent - Pipeline Execution"
echo "================================================"
echo ""

# Check for venv
if [ ! -d "venv" ]; then
    echo "[!] Virtual environment not found!"
    echo "[*] Creating venv..."
    python3 -m venv venv
    echo "[*] Installing dependencies..."
    source venv/bin/activate
    pip install -r requirements.txt
else
    source venv/bin/activate
fi

echo ""
echo "Select an option:"
echo ""
echo "1. Run FULL pipeline (collect, process, generate, publish)"
echo "2. Collect news only"
echo "3. Process events only"
echo "4. Generate content only"
echo "5. Publish ready events only"
echo ""

read -p "Enter option (1-5): " option

case $option in
    1)
        echo ""
        echo "[*] Running FULL pipeline..."
        python pipeline.py full
        ;;
    2)
        echo ""
        echo "[*] Collecting news..."
        python pipeline.py collect
        ;;
    3)
        echo ""
        echo "[*] Processing events..."
        python pipeline.py process
        ;;
    4)
        echo ""
        echo "[*] Generating content..."
        python pipeline.py generate
        ;;
    5)
        echo ""
        echo "[*] Publishing..."
        python pipeline.py publish
        ;;
    *)
        echo "[!] Invalid option"
        ;;
esac

echo ""
echo "[+] Done!"
echo ""
