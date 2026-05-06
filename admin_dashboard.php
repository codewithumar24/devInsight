<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard • DevSphere</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');
        
        body {
            font-family: 'Inter', system-ui, sans-serif;
        }
        .heading-font {
            font-family: 'Poppins', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-link {
            transition: all 0.3s ease;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(108, 99, 255, 0.15);
            color: #6C63FF;
        }
        .stat-card {
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-8px);
        }
        .table-row:hover {
            background: rgba(255,255,255,0.05);
        }
    </style>
</head>
<body class="bg-[#0F172A] text-[#E2E8F0]">

    <!-- SIDEBAR -->
    <div class="fixed left-0 top-0 h-full w-72 glass border-r border-white/10 z-50 flex flex-col">
        <div class="p-6 flex items-center gap-3 border-b border-white/10">
            <div class="w-10 h-10 bg-gradient-to-br from-[#6C63FF] to-[#00D4FF] rounded-2xl flex items-center justify-center text-white font-bold text-3xl">D</div>
            <h1 class="heading-font text-2xl font-semibold">DevSphere</h1>
            <span class="ml-auto text-xs bg-emerald-500/20 text-emerald-400 px-3 py-1 rounded-full">Admin</span>
        </div>

        <div class="flex-1 py-8 px-4 space-y-1">
            <a href="#" onclick="showSection('dashboard')" class="sidebar-link active flex items-center gap-4 px-6 py-4 rounded-2xl text-sm font-medium" id="nav-dashboard">
                <i class="fa-solid fa-house w-5"></i> Dashboard
            </a>
            <a href="#" onclick="showSection('manage')" class="sidebar-link flex items-center gap-4 px-6 py-4 rounded-2xl text-sm font-medium" id="nav-manage">
                <i class="fa-solid fa-list w-5"></i> Manage Blogs
            </a>
            <a href="#" onclick="showSection('add')" class="sidebar-link flex items-center gap-4 px-6 py-4 rounded-2xl text-sm font-medium" id="nav-add">
                <i class="fa-solid fa-plus w-5"></i> Add New Blog
            </a>
            <a href="#" class="sidebar-link flex items-center gap-4 px-6 py-4 rounded-2xl text-sm font-medium">
                <i class="fa-solid fa-users w-5"></i> Users
            </a>
            <a href="#" class="sidebar-link flex items-center gap-4 px-6 py-4 rounded-2xl text-sm font-medium">
                <i class="fa-solid fa-gear w-5"></i> Settings
            </a>
        </div>

        <div class="p-6 border-t border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-cyan-400 rounded-2xl"></div>
                <div>
                    <p class="font-medium">Umer Admin</p>
                    <p class="text-xs text-slate-400">umer@devsphere.blog</p>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="ml-72 min-h-screen">

        <!-- TOP BAR -->
        <header class="glass border-b border-white/10 sticky top-0 z-40">
            <div class="px-8 py-5 flex items-center justify-between">
                <h2 class="heading-font text-2xl font-semibold" id="page-title">Dashboard</h2>
                
                <div class="flex items-center gap-6">
                    <div class="relative">
                        <input type="text" id="search" placeholder="Search blogs..." 
                               class="bg-white/10 border border-white/20 rounded-2xl px-5 py-3 w-80 outline-none focus:border-[#6C63FF]">
                    </div>
                    <button class="relative w-10 h-10 flex items-center justify-center hover:bg-white/10 rounded-2xl">
                        <i class="fa-solid fa-bell"></i>
                        <span class="absolute top-2 right-2 w-4 h-4 bg-red-500 rounded-full text-[10px] flex items-center justify-center">3</span>
                    </button>
                    <div class="w-9 h-9 bg-gradient-to-br from-[#6C63FF] to-[#00D4FF] rounded-2xl"></div>
                </div>
            </div>
        </header>

        <!-- DASHBOARD SECTION -->
        <div id="section-dashboard" class="p-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                <div class="glass rounded-3xl p-8 stat-card">
                    <p class="text-slate-400 text-sm">Total Blogs</p>
                    <p class="text-5xl font-bold mt-3">142</p>
                    <p class="text-emerald-400 text-sm mt-4 flex items-center gap-1">↑ 12 this month</p>
                </div>
                <div class="glass rounded-3xl p-8 stat-card">
                    <p class="text-slate-400 text-sm">Total Readers</p>
                    <p class="text-5xl font-bold mt-3">10.4k</p>
                    <p class="text-emerald-400 text-sm mt-4 flex items-center gap-1">↑ 8.2%</p>
                </div>
                <div class="glass rounded-3xl p-8 stat-card">
                    <p class="text-slate-400 text-sm">Total Views</p>
                    <p class="text-5xl font-bold mt-3">248k</p>
                    <p class="text-emerald-400 text-sm mt-4 flex items-center gap-1">↑ 23%</p>
                </div>
                <div class="glass rounded-3xl p-8 stat-card">
                    <p class="text-slate-400 text-sm">Comments</p>
                    <p class="text-5xl font-bold mt-3">1,892</p>
                    <p class="text-amber-400 text-sm mt-4 flex items-center gap-1">↔ Stable</p>
                </div>
            </div>

            <h3 class="heading-font text-2xl font-semibold mb-6">Recent Blogs</h3>
            <div class="glass rounded-3xl overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="text-left p-6">Title</th>
                            <th class="text-left p-6">Category</th>
                            <th class="text-left p-6">Date</th>
                            <th class="text-left p-6">Views</th>
                            <th class="p-6">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="recent-table"></tbody>
                </table>
            </div>
        </div>

        <!-- MANAGE BLOGS SECTION -->
        <div id="section-manage" class="p-8 hidden">
            <h3 class="heading-font text-2xl font-semibold mb-6">All Blogs</h3>
            <div class="glass rounded-3xl overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="text-left p-6 w-12">ID</th>
                            <th class="text-left p-6">Blog Title</th>
                            <th class="text-left p-6">Category</th>
                            <th class="text-left p-6">Published</th>
                            <th class="text-center p-6">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="manage-table" class="text-sm"></tbody>
                </table>
            </div>
        </div>

        <!-- ADD NEW BLOG SECTION -->
        <div id="section-add" class="p-8 hidden">
            <div class="max-w-3xl">
                <h3 class="heading-font text-2xl font-semibold mb-8">Create New Blog</h3>
                <div class="glass rounded-3xl p-10">
                    <form id="addBlogForm" onsubmit="publishBlog(event)">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="col-span-2">
                                <label class="block text-sm mb-2">Blog Title</label>
                                <input type="text" id="blogTitle" required class="w-full bg-white/10 border border-white/20 rounded-2xl px-6 py-4 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm mb-2">Category</label>
                                <select id="blogCategory" class="w-full bg-white/10 border border-white/20 rounded-2xl px-6 py-4 outline-none">
                                    <option>Web Development</option>
                                    <option>JavaScript</option>
                                    <option>Laravel</option>
                                    <option>UI/UX</option>
                                    <option>Career</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm mb-2">Featured Image URL</label>
                                <input type="text" id="blogImage" value="https://picsum.photos/id/1015/1200/700" class="w-full bg-white/10 border border-white/20 rounded-2xl px-6 py-4 outline-none">
                            </div>
                        </div>

                        <div class="mt-6">
                            <label class="block text-sm mb-2">Content (Summary)</label>
                            <textarea id="blogContent" rows="10" class="w-full bg-white/10 border border-white/20 rounded-3xl px-6 py-5 outline-none" placeholder="Write blog content here..."></textarea>
                        </div>

                        <button type="submit" 
                                class="mt-8 w-full py-6 bg-gradient-to-r from-[#6C63FF] via-[#00D4FF] to-[#6C63FF] font-semibold rounded-3xl text-lg">
                            Publish Blog
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- BACK TO TOP -->
    <button onclick="window.scrollTo({top:0, behavior:'smooth'})" 
            class="fixed bottom-8 right-8 w-12 h-12 bg-[#6C63FF] rounded-2xl flex items-center justify-center shadow-xl hover:scale-110 transition-all hidden" id="backToTop">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script>
        // Tab Switching
        function showSection(section) {
            document.querySelectorAll('[id^="section-"]').forEach(sec => sec.classList.add('hidden'));
            document.getElementById(`section-${section}`).classList.remove('hidden');
            
            document.querySelectorAll('.sidebar-link').forEach(link => link.classList.remove('active'));
            document.getElementById(`nav-${section}`).classList.add('active');
            
            document.getElementById('page-title').textContent = 
                section === 'dashboard' ? 'Dashboard' : 
                section === 'manage' ? 'Manage Blogs' : 'Add New Blog';
        }

        // Fake Data for Tables
        function loadFakeData() {
            const recentHTML = `
                <tr class="table-row border-b border-white/10">
                    <td class="p-6">CSS 2026</td>
                    <td class="p-6">Web Dev</td>
                    <td class="p-6 text-slate-400">Apr 28, 2026</td>
                    <td class="p-6">24.8k</td>
                    <td class="p-6 text-center"><button class="text-[#00D4FF] hover:underline">Edit</button></td>
                </tr>`;
            
            const manageHTML = `
                <tr class="table-row border-b border-white/10">
                    <td class="p-6 font-mono text-xs">DS-142</td>
                    <td class="p-6">The New CSS Features You’ll Actually Use in 2026</td>
                    <td class="p-6"><span class="px-4 py-1 bg-purple-500/20 text-purple-400 rounded-full text-xs">Web Dev</span></td>
                    <td class="p-6 text-slate-400">Apr 28, 2026</td>
                    <td class="p-6 text-center space-x-4">
                        <button class="text-[#00D4FF] hover:underline">Edit</button>
                        <button onclick="deleteBlog(this)" class="text-red-400 hover:underline">Delete</button>
                    </td>
                </tr>`;
            
            document.getElementById('recent-table').innerHTML = recentHTML;
            document.getElementById('manage-table').innerHTML = manageHTML + manageHTML + manageHTML;
        }

        function publishBlog(e) {
            e.preventDefault();
            const title = document.getElementById('blogTitle').value;
            if (title) {
                alert(`✅ Blog "${title}" has been published successfully!`);
                document.getElementById('addBlogForm').reset();
                showSection('manage');
            }
        }

        function deleteBlog(el) {
            if (confirm("Delete this blog?")) {
                el.parentElement.parentElement.remove();
            }
        }

        // Scroll Progress & Back to Top
        window.addEventListener('scroll', () => {
            const btn = document.getElementById('backToTop');
            if (window.scrollY > 400) {
                btn.classList.remove('hidden');
            } else {
                btn.classList.add('hidden');
            }
        });

        // Initialize
        window.onload = () => {
            loadFakeData();
            showSection('dashboard');
            console.log('%cAdmin Dashboard Loaded Successfully ✨', 'color:#6C63FF; font-size:14px');
        };
    </script>
</body>
</html>