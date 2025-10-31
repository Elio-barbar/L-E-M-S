Excellent. You've correctly identified that the backend plan needs to be updated to support the more sophisticated, multi-role system we've designed. Your `PHP-Backend-Plan.md` is a fantastic, professional document that provides a solid foundation.

The core change is not to replace the existing plan, but to **augment it with a new, secure layer for the "Makina Intikhabiya" functionality**. This layer will be accessible only to users with party-specific roles.

Here are the specific changes and additions you should make to your `PHP-Backend-Plan.md` file to align it with our final design.

---

### Summary of Required Changes

1.  **Introduce Party-Specific Roles & Permissions:** Add `Party Manager` and `Party Delegate` roles.
2.  **Implement Data Scoping:** Ensure a party can *only* access its own private data (like voter opinions). This is the most critical security feature.
3.  **Add New Database Migrations & Models:** Create the `voter_opinion` table and add the new fields to the `vote`, `voter`, and `list` tables.
4.  **Create New API Endpoints:** Build a dedicated set of routes under a `/api/v1/party/` prefix for the "Makina" features.
5.  **Develop New Controllers & Services:** Write the business logic for sentiment analysis, supporter turnout tracking, and demographic result analysis.

---

### Detailed Modifications for `PHP-Backend-Plan.md`

#### **Section 3: PROJECT ARCHITECTURE**

This section needs to be updated to reflect the new party-specific logic.

*   **3.1 Laravel Directory Structure:** Add the following new files and directories.

```diff
lems-backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── API/
│   │   │   │   ├── V1/
│   │   │   │   │   ├── ... (existing controllers)
+ │   │   │   │   │   └── Party/
+ │   │   │   │   │       ├── DashboardController.php
+ │   │   │   │   │       ├── VoterSentimentController.php
+ │   │   │   │   │       ├── DelegateController.php
+ │   │   │   │   │       └── ResultsAnalysisController.php
│   │   ├── Requests/
+ │   │   │   ├── Party/
+ │   │   │   │   ├── LogVoterOpinionRequest.php
│   │   ├── Resources/
+ │   │   │   ├── VoterOpinionResource.php
│   ├── Models/
+ │   │   ├── VoterOpinion.php
│   ├── Policies/
+ │   │   ├── VoterOpinionPolicy.php
│   ├── Services/
+ │   │   ├── Party/
+ │   │   │   ├── SentimentService.php
+ │   │   │   ├── TurnoutService.php
+ │   │   │   └── DemographicsService.php
+ │   ├── Scopes/
+ │   │   ├── PartyScope.php
```

*   **3.2 API Architecture:** Add a new block for the party-specific endpoints.

```diff
### 3.2 API Architecture
... (keep all existing routes)

+ Party Portal (Makina Intikhabiya):
+ Base URL: https://api.lems.gov.lb/api/v1/party
+
+   GET    /dashboard                 # Get stats for the party dashboard
+   GET    /voters                    # Get voter list overlaid with party's private sentiment data
+   GET    /voters/{id}/opinions      # Get sentiment history for a specific voter
+   POST   /voters/{id}/opinions      # Log a new opinion/call result for a voter
+   POST   /delegate/report-turnout   # Endpoint for delegate app to report a supporter has voted
+   GET    /results/{electionId}/demographics # Get anonymized results analysis
```

#### **Section 5: DATABASE LAYER**

This is where you'll document the schema changes.

*   **5.1 Database Migrations:** Add instructions for the new and modified migrations.

    1.  **Modify `voters` table:** Add `phone` and `details` columns.
    2.  **Modify `lists` table:** Add `color` column.
    3.  **Modify `votes` table:** Add the anonymized demographic columns: `voter_age_at_vote`, `voter_gender`, `voter_religion`, `voter_district_id`, `voter_city_id`. Also, rename `candidate_id` to `preferential_candidate_id`.
    4.  **Create `voter_opinions` table:** This is the new table for the "Makina".

*   **Example Migration: `voter_opinions` table**
    *   Add this code block as an example of a new migration.

```php
// database/migrations/YYYY_MM_DD_create_voter_opinions_table.php
Schema::create('voter_opinions', function (Blueprint $table) {
    $table->uuid('opinion_id')->primary();
    $table->foreignUuid('voter_id')->constrained('voters')->onDelete('cascade');
    $table->foreignUuid('party_id')->constrained('parties')->onDelete('cascade'); // CRITICAL FOR DATA SCOPING
    $table->foreignUuid('user_id')->comment('User who logged the opinion')->constrained('users');
    $table->enum('sentiment', ['With', 'Against', 'Neutral', 'Unknown']);
    $table->text('notes')->nullable();
    $table->date('survey_date');
    $table->timestamps();
});
```

*   **5.2 Eloquent Models:** Document the new model and relationships.

    1.  **Create `VoterOpinion` model:** Define its `fillable` properties and relationships (`belongsTo` Voter, Party, User).
    2.  **Update `Voter` model:** Add the `hasMany(VoterOpinion::class)` relationship.
    3.  **Update `User` model:** Add a `belongsTo(Party::class)` relationship to link campaign users to their party.
    4.  **Implement `PartyScope`:** This is the most important part for security. Add a section explaining how to use a Laravel global scope to automatically filter `VoterOpinion` queries so a party can **never** see another party's data.

*   **Example `PartyScope` (app/Scopes/PartyScope.php)**

```php
<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class PartyScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        // Only apply scope if a user is authenticated and belongs to a party
        if (Auth::check() && Auth::user()->party_id) {
            $builder->where('party_id', Auth::user()->party_id);
        }
    }
}
```

*   **Applying the Scope in `VoterOpinion` model:**

```php
// In app/Models/VoterOpinion.php
protected static function booted()
{
    static::addGlobalScope(new \App\Scopes\PartyScope);
}
```

#### **Section 6: AUTHENTICATION & AUTHORIZATION**

*   **6.5 API Routes (`routes/api.php`):** Add the new route group for the party portal.

```php
// In routes/api.php
Route::middleware(['auth:sanctum', 'role:Party Manager|Party Delegate'])
    ->prefix('v1/party')
    ->name('party.')
    ->group(function () {
        Route::get('/dashboard', [Party\DashboardController::class, 'index']);
        Route::get('/voters', [Party\VoterSentimentController::class, 'index']);
        Route::post('/voters/{voter}/opinions', [Party\VoterSentimentController::class, 'store']);
        // ... other party routes
    });
```

#### **Section 7: CORE API DEVELOPMENT**

This section needs to detail the new controllers for the party functionality.

*   **New Subsection: `7.4 Party Voter Sentiment Controller`**
    *   Detail the `VoterSentimentController`, which will be responsible for fetching the voter list and overlaying it with the party's private opinion data. It will also handle logging new opinions.

*   **Example Controller Method for Logging Sentiment**

```php
// In app/Http/Controllers/API/V1/Party/VoterSentimentController.php
use App\Http\Requests\Party\LogVoterOpinionRequest;
use App\Models\Voter;
use App\Models\VoterOpinion;

public function store(LogVoterOpinionRequest $request, Voter $voter)
{
    // The VoterOpinionPolicy would authorize that the user can log an opinion
    // $this->authorize('create', VoterOpinion::class);

    $opinion = $voter->voterOpinions()->create([
        'party_id' => auth()->user()->party_id, // Associates opinion with the user's party
        'user_id' => auth()->id(),
        'sentiment' => $request->sentiment,
        'notes' => $request->notes,
        'survey_date' => $request->survey_date,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Voter opinion logged successfully.',
        'data' => new VoterOpinionResource($opinion),
    ], 201);
}
```

*   **New Subsection: `7.5 Party Results Analysis Controller`**
    *   Describe the controller that will handle queries against the anonymized `Vote` table. This is where you leverage the `voter_age_at_vote`, `voter_gender`, etc., fields to provide powerful, private analytics to the party.

By adding these sections and modifications, your `PHP-Backend-Plan.md` will accurately reflect the sophisticated, multi-layered architecture of your complete system, clearly separating the neutral public functions from the private, strategic "Makina Intikhabiya" features.