# CodeForge_DBMS
What Does CodeForge_DBMS Do? 
This is a modified platform similar to Codeforces
Objective:
To create a database-driven platform for managing coding problems, submissions, contests, and user performance, focusing on high data management and analytics without complex AI or real-time systems.
Key Features (Database Focused):
User Weakness Analyzer: Track users’ submissions and weak topics to show areas for improvement.
Beginner Problem Recommendation: Suggest problems to users based on unsolved topics or tags.
Contest Ranking System: Rank users in contests based on scores.
Submission Time Analysis: Track when users submit solutions to analyze activity trends.
Local Contest Management: Manage local contests with participants and scores.
Performance Dashboard: Show performance statistics for users by university.
Problem Difficulty Auto-Adjust: Update problem difficulty based on number of successful solves.
Practice Problem Set Generator: Generate practice sets of problems by topic or difficulty.
Topic Progress Tracker: Track the number of problems solved in each topic per user.
Submission Heatmap: Visualize user submission activity over time.
User Rivalry Tracker: Compare solved problems between two users.
Solution Stats Tracker: Store and analyze basic metrics like code length and runtime.
Contest Problem Mistake Log: Record test cases where users’ solutions failed.

Comparison Between Codeforces And Our DBMS Project :
1. User Weakness Analyzer
Codeforces:
Does not clearly show which topics a user is weak at.
My Project:
Your DBMS will analyze all submissions and find the topics where a user makes the most mistakes.

2. Beginner Problem Recommendation
Codeforces:
Does not give beginner-friendly personalized suggestions.
My Project:
Recommends problems based on unsolved topics, tags, and user's weakness data.

3. Submission Time Analysis
Codeforces:
Shows submissions but no analysis of active hours or patterns.
My Project:
Stores timestamps and shows the user’s most active time.
4. Local Contest Management
Codeforces:
Only online contests, no direct support for local/offline contests.
My Project:
Can fully manage local contests with local rankings.
5. University Performance Dashboard
Codeforces:
Shows user profiles, but no dedicated university-wide analytics.
My Project:
Shows how a specific university performs: total solves, best users, trends.

6. Problem Difficulty Auto-Adjust
Codeforces:
Difficulty is mostly static and manually adjusted.
My Project:
Difficulty auto-updates based on solve count from your database.
7. Practice Problem Set Generator
Codeforces:
No automatic custom practice set based on user weakness or chosen topics.
My Project:
Generates smart practice sets using tags, difficulty, or user mistakes.
8. Topic Progress Tracker
Codeforces:
Does not track topic-wise progress clearly.
My Project:
Shows progress for each topic like Graph, DP, Math, etc.
9. Submission Heatmap
Codeforces:
Has a heatmap but not very detailed or user-specific analytics.
My Project:
Stores all timestamps and generates detailed heatmap analytics (daily, weekly).
10. User Rivalry Tracker
Codeforces:
Users cannot directly compare solved problems with another user.
My Project:
Two users can compare who solved more topics or problems.
11. Solution Stats Tracker
Codeforces:
Shows runtime/memory but does not analyze trends.
My Project:
Stores code length, runtime, memory and shows stats like best performance, shortest code.
13. Contest Problem Mistake Log
Codeforces:
Shows wrong answer count but does not show which test cases users fail most.
My Project:
Stores failed test cases and analyzes which ones cause the most mistakes.

Tables (Possible Main Entities):
1.Users
2.Problems
3.Submissions
4.Contests
5.ContestParticipants (junction table for Many-to-Many)
6.TopicProgress
7.PracticeSet
8.TestCaseLog
Technology:
#Database: MySQL
#SQL Focus: Queries, joins, aggregation, triggers, mapping tables
#Optional Frontend: Simple web interface to insert/view data
Possible Outcome:
A fully functional beginner-friendly coding platform that demonstrates high data management skills.
Helps track user progress, problem statistics, contest scores, and analytics in a database-heavy environment.




