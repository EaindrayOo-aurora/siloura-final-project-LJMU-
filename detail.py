import sys
import json

from pyswip import Prolog


try:

    # ---------------------------------------------------------
    # GET OUTFIT ID
    # ---------------------------------------------------------

    outfit_id = int(sys.argv[1])

    body_type = ""

    if len(sys.argv) > 2:
        body_type = sys.argv[2].lower().strip()


    # ---------------------------------------------------------
    # START PROLOG
    # ---------------------------------------------------------

    prolog = Prolog()


    # fashion.pl is inside the prolog folder.
    # PHP changes the working directory to prolog/
    # before running detail.py.

    prolog.consult("fashion.pl")


    matching = []
    similar = []


    # =========================================================
    # MATCHING OUTFITS
    # =========================================================
    #
    # Your fashion.pl uses:
    #
    # matching(CurrentID, MatchingID).
    #
    # NOT:
    #
    # matching_outfit(CurrentID, MatchingID).
    #
    # =========================================================

    try:

        query = f"matching({outfit_id}, ID)"

        for result in prolog.query(query):

            try:

                matching_id = int(result["ID"])

                if matching_id != outfit_id:
                    matching.append(matching_id)

            except (ValueError, TypeError):

                continue


    except Exception:

        matching = []


    # =========================================================
    # SIMILAR OUTFITS
    # =========================================================
    #
    # Your fashion.pl uses:
    #
    # similar(CurrentID, SimilarID).
    #
    # NOT:
    #
    # similar_outfit(CurrentID, SimilarID).
    #
    # =========================================================

    try:

        query = f"similar({outfit_id}, ID)"

        for result in prolog.query(query):

            try:

                similar_id = int(result["ID"])

                if similar_id != outfit_id:
                    similar.append(similar_id)

            except (ValueError, TypeError):

                continue


    except Exception:

        similar = []


    # =========================================================
    # REMOVE DUPLICATES
    # =========================================================

    matching = list(
        dict.fromkeys(matching)
    )

    similar = list(
        dict.fromkeys(similar)
    )


    # =========================================================
    # REMOVE MATCHING ITEMS FROM SIMILAR
    # =========================================================
    #
    # This prevents the same outfit from appearing
    # in both sections.
    #
    # =========================================================

    similar = [
        outfit
        for outfit in similar
        if outfit not in matching
    ]


    # =========================================================
    # RETURN JSON
    # =========================================================

    print(
        json.dumps({

            "status": "success",

            "outfit_id": outfit_id,

            "body_type": body_type,

            "matching": matching,

            "similar": similar

        })
    )


except Exception as e:

    print(
        json.dumps({

            "status": "error",

            "message": str(e),

            "matching": [],

            "similar": []

        })
    )