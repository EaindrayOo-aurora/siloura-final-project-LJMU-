import sys
import json
import os
from pyswip import Prolog

try:
    body_type = sys.argv[1].lower().replace(" ", "_")

    prolog = Prolog()

    base_dir = os.path.dirname(os.path.abspath(__file__))
    fashion_file = os.path.join(base_dir, "prolog", "fashion.pl")

    prolog.consult(fashion_file)

    results = []

    query = f"recommend('{body_type}', ID)"

    for result in prolog.query(query):
        results.append(int(result["ID"]))

    print(json.dumps({
        "status": "success",
        "body_type": body_type,
        "outfit_ids": results
    }))

except Exception as e:

    print(json.dumps({
        "status": "error",
        "message": str(e)
    }))